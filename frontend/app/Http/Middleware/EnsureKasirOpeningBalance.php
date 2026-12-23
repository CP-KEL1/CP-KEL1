<?php

namespace App\Http\Middleware;

use App\Models\CashierShift;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureKasirOpeningBalance
{
    /**
     * Pastikan Kasir sudah mengisi saldo awal shift sebelum mengakses dashboard & menu kasir lainnya.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $shiftId = $request->session()->get('kasir_shift_id');
        $kasirId = Auth::guard('kasir')->id();

        $isValid = false;
        if ($shiftId && $kasirId) {
            if (Schema::hasTable('cashier_shifts')) {
                $isValid = CashierShift::whereKey($shiftId)
                    ->where('user_id', $kasirId)
                    ->exists();
            } else {
                $isValid = true;
            }
        }

        if (!$isValid) {
            $request->session()->forget('kasir_shift_id');

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Saldo awal kasir belum diinput.',
                ], 409);
            }

            return redirect()
                ->route('kasir.opening-balance.create')
                ->with('info', 'Silakan masukkan saldo awal kasir terlebih dahulu sebelum masuk ke dashboard.');
        }

        return $next($request);
    }
}
