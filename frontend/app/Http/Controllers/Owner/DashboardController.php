<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AiStockDemandService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        // ==========================================
        // 1. TOTAL PESANAN HARI INI
        // ==========================================
        $totalOrders = DB::table('orders')
            ->whereDate('ordered_at', $today)
            ->count();

        // ==========================================
        // 2. JUMLAH MENU TERSEDIA
        // ==========================================
        $availableMenus = DB::table('menus')
            ->where('availability_status', 'Tersedia')
            ->count();

        // ==========================================
        // 3. PESANAN YANG SEDANG DIPROSES
        // ==========================================
        $processingOrders = DB::table('orders')
            ->where('order_status', 'Diproses')
            ->count();

        // ==========================================
        // 4. TOTAL PENDAPATAN HARI INI
        // ==========================================
        $todayRevenue = DB::table('transactions')
            ->whereDate('transaction_at', $today)
            ->where('payment_status', 'Berhasil')
            ->sum('amount');

        // ==========================================
        // 5. PESANAN TERBARU
        // ==========================================
        $recentOrders = DB::table('orders')
            ->leftJoin(
                'dining_tables',
                'orders.dining_table_id',
                '=',
                'dining_tables.id'
            )
            ->select(
                'orders.*',
                'dining_tables.table_number'
            )
            ->orderByDesc('orders.ordered_at')
            ->limit(5)
            ->get();

        // ==========================================
        // 6. DATA GRAFIK PENJUALAN 7 HARI TERAKHIR
        // ==========================================
        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today();

        $dailySales = DB::table('transactions')
            ->selectRaw(
                'DATE(transaction_at) as sale_date, SUM(amount) as total'
            )
            ->whereBetween('transaction_at', [
                $startDate->toDateString() . ' 00:00:00',
                $endDate->toDateString() . ' 23:59:59'
            ])
            ->where('payment_status', 'Berhasil')
            ->groupBy(DB::raw('DATE(transaction_at)'))
            ->pluck('total', 'sale_date');

        $salesChart = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateKey = $date->toDateString();

            $salesChart->push([
                'label' => $date->translatedFormat('d M'),
                'date' => $dateKey,
                'total' => (float) ($dailySales[$dateKey] ?? 0),
            ]);
        }

        // ==========================================
        // 7. DATA 4 MENU TERLARIS
        // ==========================================
        $bestMenus = DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->select(
                'menus.id',
                'menus.name',
                'menus.image_path',
                DB::raw('SUM(order_items.quantity) as total_sold')
            )
            ->groupBy(
                'menus.id',
                'menus.name',
                'menus.image_path'
            )
            ->orderByDesc('total_sold')
            ->limit(4)
            ->get();

        // ==========================================
        // 8. AI STOCK DEMAND PREDICTION (SRS F16)
        // ==========================================
        $forecastDays = (int) $request->query('forecast_days', 7);
        if (!in_array($forecastDays, [3, 7, 14], true)) {
            $forecastDays = 7;
        }
        $stockPrediction = AiStockDemandService::predict($forecastDays);

        // ==========================================
        // 9. TAMPILKAN DASHBOARD OWNER
        // ==========================================
        return view('owner.dashboard', compact(
            'totalOrders',
            'availableMenus',
            'processingOrders',
            'todayRevenue',
            'recentOrders',
            'salesChart',
            'bestMenus',
            'stockPrediction'
        ));
    }
}
