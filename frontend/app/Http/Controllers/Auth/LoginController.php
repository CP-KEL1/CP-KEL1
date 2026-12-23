<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\User;
use App\Services\ActivityNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class LoginController extends Controller
{
    /**
     * Proses login Owner atau Kasir.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cari pengguna berdasarkan email.
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang dimasukkan salah.',
                ])
                ->onlyInput('email');
        }

        // Tentukan guard berdasarkan role.
        if ($user->role === 'Owner') {
            $guard = 'owner';
            $destination = 'dashboard.owner';
        } elseif ($user->role === 'Kasir') {
            $guard = 'kasir';
            $destination = 'kasir.opening-balance.create';
        } else {
            return back()
                ->withErrors([
                    'email' => 'Role pengguna tidak dikenali.',
                ])
                ->onlyInput('email');
        }

        // Login menggunakan guard sesuai role.
        if (!Auth::guard($guard)->attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang dimasukkan salah.',
                ])
                ->onlyInput('email');
        }

        // Regenerasi session ID tanpa menghapus guard lainnya.
        $request->session()->regenerate();

        // Pastikan setiap login baru Kasir wajib mengisi saldo awal terlebih dahulu.
        if ($user->role === 'Kasir') {
            $request->session()->forget('kasir_shift_id');
        }

        ActivityNotificationService::log(
            actorRole: $user->role,
            actorName: $user->name,
            category: 'auth',
            action: 'login',
            title: 'Login Sistem',
            message: "{$user->name} ({$user->role}) berhasil masuk ke sistem.",
            targetRole: 'Owner',
            referenceType: 'user',
            referenceId: $user->id
        );

        return redirect()->route($destination);
    }

    /**
     * Logout khusus Owner.
     */
    public function logoutOwner(Request $request): RedirectResponse
    {
        $user = Auth::guard('owner')->user();

        if ($user) {
            ActivityNotificationService::log(
                actorRole: 'Owner',
                actorName: $user->name,
                category: 'auth',
                action: 'logout',
                title: 'Logout Owner',
                message: "{$user->name} (Owner) keluar dari sistem.",
                targetRole: 'Owner',
                referenceType: 'user',
                referenceId: $user->id
            );
        }

        Auth::guard('owner')->logout();

        return redirect()->route('login');
    }

    /**
     * Logout khusus Kasir.
     */
    public function logoutKasir(Request $request): RedirectResponse
    {
        $user = Auth::guard('kasir')->user();

        if ($user) {
            ActivityNotificationService::log(
                actorRole: 'Kasir',
                actorName: $user->name,
                category: 'auth',
                action: 'logout',
                title: 'Logout Kasir',
                message: "{$user->name} (Kasir) keluar dari sistem.",
                targetRole: 'Owner',
                referenceType: 'user',
                referenceId: $user->id
            );
        }

        $shiftId = $request->session()->pull('kasir_shift_id');
        if ($shiftId && Schema::hasTable('cashier_shifts')) {
            $updateData = ['closed_at' => now()];
            if (Schema::hasColumn('cashier_shifts', 'status')) {
                $updateData['status'] = 'closed';
            }

            CashierShift::whereKey($shiftId)
                ->whereNull('closed_at')
                ->update($updateData);
        }

        Auth::guard('kasir')->logout();

        return redirect()->route('login');
    }
}
