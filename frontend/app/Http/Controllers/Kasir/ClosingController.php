<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\CashierSetting;
use App\Models\CashierShift;
use App\Models\Transaction;
use App\Services\ActivityNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClosingController extends Controller
{
    private function calculateShiftSummary(CashierShift $shift): array
    {
        $query = Transaction::where('payment_status', 'Berhasil')
            ->where('transaction_at', '>=', $shift->opened_at);

        if ($shift->closed_at) {
            $query->where('transaction_at', '<=', $shift->closed_at);
        }

        $transactions = $query->get(['amount', 'payment_method']);

        $cashSales = 0.0;
        $qrisSales = 0.0;
        $transferSales = 0.0;
        $otherNonCashSales = 0.0;
        $cashCount = 0;
        $nonCashCount = 0;

        foreach ($transactions as $tx) {
            $amount = (float) $tx->amount;
            $method = strtolower(trim((string) $tx->payment_method));

            if ($method === 'tunai') {
                $cashSales += $amount;
                $cashCount++;
            } elseif ($method === 'qris') {
                $qrisSales += $amount;
                $nonCashCount++;
            } elseif ($method === 'transfer') {
                $transferSales += $amount;
                $nonCashCount++;
            } else {
                $otherNonCashSales += $amount;
                $nonCashCount++;
            }
        }

        $nonCashSales = $qrisSales + $transferSales + $otherNonCashSales;
        $totalSales = $cashSales + $nonCashSales;
        $expectedClosing = (float) $shift->opening_balance + $cashSales;

        return [
            'cash_sales' => round($cashSales, 2),
            'qris_sales' => round($qrisSales, 2),
            'transfer_sales' => round($transferSales, 2),
            'other_non_cash_sales' => round($otherNonCashSales, 2),
            'non_cash_sales' => round($nonCashSales, 2),
            'total_sales' => round($totalSales, 2),
            'total_transactions' => $cashCount + $nonCashCount,
            'cash_transactions_count' => $cashCount,
            'non_cash_transactions_count' => $nonCashCount,
            'expected_closing_balance' => round($expectedClosing, 2),
        ];
    }

    public function index(Request $request): View
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $shift = CashierShift::findOrFail($request->session()->get('kasir_shift_id'));
        $summary = $this->calculateShiftSummary($shift);

        $recentClosings = CashierShift::where('user_id', $kasir->id)
            ->where('status', 'closed')
            ->latest('closed_at')
            ->limit(5)
            ->get();

        return view('kasir.closing.index', compact('kasir', 'shift', 'summary', 'recentClosings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $raw = $request->input('actual_closing_balance');
        if (is_string($raw)) {
            $cleaned = trim($raw);
            $cleaned = preg_replace('/^rp\.?\s*/i', '', $cleaned);
            $cleaned = str_replace(' ', '', $cleaned);

            if (preg_match('/^\d{1,3}(\.\d{3})+$/', $cleaned)) {
                $cleaned = str_replace('.', '', $cleaned);
            } elseif (preg_match('/^\d{1,3}(\.\d{3})+,\d{1,2}$/', $cleaned)) {
                $cleaned = str_replace(['.', ','], ['', '.'], $cleaned);
            } elseif (str_contains($cleaned, ',') && !str_contains($cleaned, '.')) {
                $cleaned = str_replace(',', '.', $cleaned);
            }

            $request->merge(['actual_closing_balance' => $cleaned]);
        }

        $validated = $request->validate([
            'actual_closing_balance' => 'required|numeric|min:0|max:999999999',
            'closing_note' => 'nullable|string|max:255',
        ], [
            'actual_closing_balance.required' => 'Uang fisik di laci wajib diisi.',
            'actual_closing_balance.numeric' => 'Uang fisik di laci harus berupa angka yang valid.',
            'actual_closing_balance.min' => 'Uang fisik di laci tidak boleh kurang dari 0.',
            'actual_closing_balance.max' => 'Nominal terlalu besar.',
            'closing_note.max' => 'Catatan closing maksimal 255 karakter.',
        ]);

        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $shift = CashierShift::where('user_id', $kasir->id)
            ->findOrFail($request->session()->get('kasir_shift_id'));

        $closedAt = now();
        $shift->closed_at = $closedAt;
        $summary = $this->calculateShiftSummary($shift);

        $actual = round((float) $validated['actual_closing_balance'], 2);
        $difference = round($actual - $summary['expected_closing_balance'], 2);
        $closingNote = isset($validated['closing_note']) && trim($validated['closing_note']) !== ''
            ? trim($validated['closing_note'])
            : null;

        $kasirSetting = CashierSetting::forUser($kasir);
        if ($kasirSetting->require_closing_note_on_diff && abs($difference) >= 0.01 && $closingNote === null) {
            return back()
                ->withInput()
                ->withErrors([
                    'closing_note' => 'Catatan closing wajib diisi karena terdapat selisih kas.',
                ]);
        }

        $shift->update([
            'cash_sales' => $summary['cash_sales'],
            'non_cash_sales' => $summary['non_cash_sales'],
            'total_sales' => $summary['total_sales'],
            'total_transactions' => $summary['total_transactions'],
            'expected_closing_balance' => $summary['expected_closing_balance'],
            'actual_closing_balance' => $actual,
            'difference_amount' => $difference,
            'closing_note' => $closingNote,
            'status' => 'closed',
            'closed_at' => $closedAt,
        ]);

        $formattedExpected = ActivityNotificationService::formatRupiah($summary['expected_closing_balance']);
        $formattedActual = ActivityNotificationService::formatRupiah($actual);
        $diffText = abs($difference) < 0.01
            ? 'Sesuai (Rp 0)'
            : ($difference > 0
                ? 'Lebih +' . ActivityNotificationService::formatRupiah($difference)
                : 'Kurang -' . ActivityNotificationService::formatRupiah(abs($difference)));

        ActivityNotificationService::log(
            actorRole: 'Kasir',
            actorName: $kasir->name,
            category: 'kasir_shift',
            action: 'close',
            title: 'Closing Kasir Selesai',
            message: "{$kasir->name} menyelesaikan closing kasir. Kas seharusnya: {$formattedExpected}, uang fisik: {$formattedActual} ({$diffText}).",
            targetRole: 'Owner',
            referenceType: 'cashier_shift',
            referenceId: $shift->id,
            metadata: [
                'shift_id' => $shift->id,
                'opening_balance' => (float) $shift->opening_balance,
                'cash_sales' => $summary['cash_sales'],
                'non_cash_sales' => $summary['non_cash_sales'],
                'total_sales' => $summary['total_sales'],
                'expected_closing_balance' => $summary['expected_closing_balance'],
                'actual_closing_balance' => $actual,
                'difference_amount' => $difference,
            ]
        );

        $request->session()->forget('kasir_shift_id');

        return redirect()
            ->route('kasir.closing.summary', $shift->id)
            ->with('success', 'Closing kasir berhasil disimpan!');
    }

    public function summary(Request $request, CashierShift $shift): Response
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();

        if ((int) $shift->user_id !== (int) $kasir?->id) {
            abort(403);
        }

        $summary = $this->calculateShiftSummary($shift);

        return response()
            ->view('kasir.closing.summary', compact('kasir', 'shift', 'summary'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}
