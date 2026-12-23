<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\CashierSetting;
use App\Models\CashierShift;
use App\Services\ActivityNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class OpeningBalanceController extends Controller
{
    public function create(Request $request): Response|RedirectResponse
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();

        $existingShiftId = $request->session()->get('kasir_shift_id');
        if ($existingShiftId && $kasir) {
            $hasValidShift = Schema::hasTable('cashier_shifts')
                ? CashierShift::whereKey($existingShiftId)->where('user_id', $kasir->id)->exists()
                : true;

            if ($hasValidShift) {
                return redirect()->route('dashboard.kasir');
            }

            $request->session()->forget('kasir_shift_id');
        }

        $lastShift = null;
        if ($kasir && Schema::hasTable('cashier_shifts')) {
            $lastShift = CashierShift::where('user_id', $kasir->id)
                ->latest('opened_at')
                ->first();
        }

        $settings = CashierSetting::forUser($kasir);
        $defaultOpeningBalance = (float) ($settings->default_opening_balance ?? 0);

        return response()
            ->view('kasir.opening-balance', compact('kasir', 'lastShift', 'defaultOpeningBalance'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function store(Request $request): RedirectResponse
    {
        $raw = $request->input('opening_balance');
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

            $request->merge(['opening_balance' => $cleaned]);
        }

        $validated = $request->validate([
            'opening_balance' => 'required|numeric|min:0|max:999999999',
            'note' => 'nullable|string|max:255',
        ], [
            'opening_balance.required' => 'Saldo awal wajib diisi.',
            'opening_balance.numeric' => 'Saldo awal harus berupa angka yang valid.',
            'opening_balance.min' => 'Saldo awal tidak boleh kurang dari 0.',
            'opening_balance.max' => 'Nominal saldo awal terlalu besar.',
            'note.max' => 'Catatan shift maksimal 255 karakter.',
        ]);

        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $openingBalance = (float) $validated['opening_balance'];
        $note = isset($validated['note']) && trim($validated['note']) !== ''
            ? trim($validated['note'])
            : null;

        $shift = CashierShift::create([
            'user_id' => $kasir->id,
            'shift_date' => today(),
            'opening_balance' => $openingBalance,
            'note' => $note,
            'opened_at' => now(),
        ]);

        $request->session()->put('kasir_shift_id', $shift->id);

        $formattedBalance = ActivityNotificationService::formatRupiah($shift->opening_balance);

        ActivityNotificationService::log(
            actorRole: 'Kasir',
            actorName: $kasir->name,
            category: 'kasir_shift',
            action: 'open',
            title: 'Shift Kasir Dibuka',
            message: "{$kasir->name} membuka shift kasir dengan saldo awal {$formattedBalance}.",
            targetRole: 'Owner',
            referenceType: 'cashier_shift',
            referenceId: $shift->id,
            metadata: [
                'shift_id' => $shift->id,
                'opening_balance' => (float) $shift->opening_balance,
                'note' => $note,
            ]
        );

        return redirect()
            ->route('dashboard.kasir')
            ->with('success', "Saldo awal sebesar {$formattedBalance} berhasil disimpan. Selamat bertugas!");
    }
}
