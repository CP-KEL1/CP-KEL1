<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\CashierSetting;
use App\Services\ActivityNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $settings = CashierSetting::forUser($kasir);

        $requestedTab = $request->query('tab');
        $activeTab = in_array($requestedTab, ['struk', 'bluetooth', 'notifikasi', 'operasional', 'akun'], true)
            ? $requestedTab
            : 'struk';

        return view('kasir.settings.index', compact('kasir', 'settings', 'activeTab'));
    }

    public function updateReceipt(Request $request): RedirectResponse
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $settings = CashierSetting::forUser($kasir);

        $validated = $request->validate([
            'paper_size' => 'required|in:58mm,80mm,A4',
            'receipt_header_title' => 'required|string|max:100',
            'receipt_header_address' => 'nullable|string|max:255',
            'receipt_header_phone' => 'nullable|string|max:30',
            'receipt_footer_text' => 'required|string|max:255',
            'default_receipt_type' => 'required|in:pelanggan,dapur',
            'print_copies' => 'required|integer|min:1|max:3',
        ], [
            'paper_size.in' => 'Ukuran kertas harus 58mm, 80mm, atau A4.',
            'receipt_header_title.required' => 'Judul header struk wajib diisi.',
            'receipt_footer_text.required' => 'Teks footer struk wajib diisi.',
            'print_copies.min' => 'Jumlah salinan minimal 1.',
            'print_copies.max' => 'Jumlah salinan maksimal 3.',
        ]);

        $settings->fill([
            'paper_size' => $validated['paper_size'],
            'receipt_header_title' => trim($validated['receipt_header_title']),
            'receipt_header_address' => $validated['receipt_header_address'] ? trim($validated['receipt_header_address']) : null,
            'receipt_header_phone' => $validated['receipt_header_phone'] ? trim($validated['receipt_header_phone']) : null,
            'receipt_footer_text' => trim($validated['receipt_footer_text']),
            'default_receipt_type' => $validated['default_receipt_type'],
            'print_copies' => (int) $validated['print_copies'],
            'show_logo_on_receipt' => $request->boolean('show_logo_on_receipt'),
            'show_cashier_name' => $request->boolean('show_cashier_name'),
            'show_customer_name' => $request->boolean('show_customer_name'),
            'show_kitchen_notes' => $request->boolean('show_kitchen_notes'),
            'auto_print_receipt' => $request->boolean('auto_print_receipt'),
        ])->save();

        return redirect()
            ->route('kasir.settings.index', ['tab' => 'struk'])
            ->with('success', 'Pengaturan struk kasir berhasil disimpan!');
    }

    public function updateBluetooth(Request $request): JsonResponse|RedirectResponse
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $settings = CashierSetting::forUser($kasir);

        $validated = $request->validate([
            'printer_connection' => 'required|in:browser,bluetooth,usb',
            'bluetooth_device_name' => 'nullable|string|max:120',
            'bluetooth_device_id' => 'nullable|string|max:120',
            'escpos_char_width' => 'required|in:32,48',
        ], [
            'printer_connection.in' => 'Metode koneksi printer tidak valid.',
            'escpos_char_width.in' => 'Lebar karakter ESC/POS harus 32 atau 48.',
        ]);

        $settings->fill([
            'printer_connection' => $validated['printer_connection'],
            'bluetooth_device_name' => isset($validated['bluetooth_device_name']) && trim($validated['bluetooth_device_name']) !== ''
                ? trim($validated['bluetooth_device_name'])
                : null,
            'bluetooth_device_id' => isset($validated['bluetooth_device_id']) && trim($validated['bluetooth_device_id']) !== ''
                ? trim($validated['bluetooth_device_id'])
                : null,
            'escpos_char_width' => (int) $validated['escpos_char_width'],
            'auto_cut_paper' => $request->boolean('auto_cut_paper'),
            'open_cash_drawer' => $request->boolean('open_cash_drawer'),
        ])->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Pengaturan printer & Bluetooth berhasil disimpan.',
                'settings' => [
                    'printer_connection' => $settings->printer_connection,
                    'bluetooth_device_name' => $settings->bluetooth_device_name,
                    'bluetooth_device_id' => $settings->bluetooth_device_id,
                    'escpos_char_width' => $settings->escpos_char_width,
                    'auto_cut_paper' => $settings->auto_cut_paper,
                    'open_cash_drawer' => $settings->open_cash_drawer,
                ],
            ]);
        }

        return redirect()
            ->route('kasir.settings.index', ['tab' => 'bluetooth'])
            ->with('success', 'Pengaturan printer & Bluetooth berhasil disimpan!');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $settings = CashierSetting::forUser($kasir);

        $validated = $request->validate([
            'poll_interval_seconds' => 'required|in:3,4,6,10',
        ], [
            'poll_interval_seconds.in' => 'Interval sinkronisasi harus 3, 4, 6, atau 10 detik.',
        ]);

        $settings->fill([
            'sound_enabled' => $request->boolean('sound_enabled'),
            'toast_enabled' => $request->boolean('toast_enabled'),
            'poll_interval_seconds' => (int) $validated['poll_interval_seconds'],
        ])->save();

        return redirect()
            ->route('kasir.settings.index', ['tab' => 'notifikasi'])
            ->with('success', 'Pengaturan notifikasi & suara berhasil disimpan!');
    }

    public function updateOperational(Request $request): RedirectResponse
    {
        $raw = $request->input('default_opening_balance');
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

            $request->merge(['default_opening_balance' => $cleaned]);
        }

        $validated = $request->validate([
            'default_opening_balance' => 'required|numeric|min:0|max:999999999',
        ], [
            'default_opening_balance.required' => 'Saldo awal default wajib diisi.',
            'default_opening_balance.numeric' => 'Saldo awal default harus berupa angka.',
            'default_opening_balance.min' => 'Saldo awal default tidak boleh negatif.',
        ]);

        $kasir = Auth::guard('kasir')->user() ?? auth()->user();
        $settings = CashierSetting::forUser($kasir);

        $settings->fill([
            'default_opening_balance' => round((float) $validated['default_opening_balance'], 2),
            'require_closing_note_on_diff' => $request->boolean('require_closing_note_on_diff'),
            'confirm_before_closing' => $request->boolean('confirm_before_closing'),
        ])->save();

        return redirect()
            ->route('kasir.settings.index', ['tab' => 'operasional'])
            ->with('success', 'Pengaturan operasional shift berhasil disimpan!');
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $kasir = Auth::guard('kasir')->user() ?? auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $kasir->id,
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
        ];

        if ($request->filled('password')) {
            $payload['password'] = $validated['password'];
        }

        $kasir->forceFill($payload)->save();

        ActivityNotificationService::log(
            actorRole: 'Kasir',
            actorName: $kasir->name,
            category: 'pengaturan',
            action: 'update',
            title: 'Akun Kasir Diperbarui',
            message: "{$kasir->name} memperbarui informasi akun kasir ({$kasir->email}).",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $kasir->id
        );

        return redirect()
            ->route('kasir.settings.index', ['tab' => 'akun'])
            ->with('success', 'Informasi akun kasir berhasil diperbarui!');
    }
}
