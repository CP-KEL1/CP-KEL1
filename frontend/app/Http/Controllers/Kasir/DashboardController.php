<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Total penjualan hari ini dari transaksi berhasil
        $totalPenjualanHariIni = Transaction::whereDate('transaction_at', $today)
            ->where('payment_status', 'Berhasil')
            ->sum('amount');

        // Total penjualan kemarin
        $totalPenjualanKemarin = Transaction::whereDate('transaction_at', $yesterday)
            ->where('payment_status', 'Berhasil')
            ->sum('amount');

        // Persentase perubahan penjualan
        if ($totalPenjualanKemarin > 0) {
            $persentasePenjualan = (
                ($totalPenjualanHariIni - $totalPenjualanKemarin)
                / $totalPenjualanKemarin
            ) * 100;
        } else {
            $persentasePenjualan = $totalPenjualanHariIni > 0 ? 100 : 0;
        }

        // Jumlah transaksi berhasil hari ini
        $jumlahTransaksiHariIni = Transaction::whereDate('transaction_at', $today)
            ->where('payment_status', 'Berhasil')
            ->count();

        // Jumlah pesanan yang sedang diproses
        $pesananDiproses = Order::where('order_status', 'Diproses')
            ->count();

        // Shift aktif & saldo awal kasir
        $activeShift = null;
        if (Schema::hasTable('cashier_shifts') && $request->session()->has('kasir_shift_id')) {
            $activeShift = CashierShift::find($request->session()->get('kasir_shift_id'));
        }
        $saldoAwal = (float) ($activeShift?->opening_balance ?? 0);

        // Lima transaksi terbaru
        $transaksiTerbaru = Transaction::with('order')
            ->latest('transaction_at')
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalPenjualanHariIni',
            'persentasePenjualan',
            'jumlahTransaksiHariIni',
            'pesananDiproses',
            'transaksiTerbaru',
            'activeShift',
            'saldoAwal'
        ));
    }
}
