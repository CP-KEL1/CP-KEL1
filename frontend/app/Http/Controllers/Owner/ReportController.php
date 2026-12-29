<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\ActivityNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // ==========================================
    // 1. HALAMAN LAPORAN
    // ==========================================

    public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return view('owner.reports.index', $data);
    }

    // ==========================================
    // 2. EXPORT EXCEL
    // ==========================================

    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);
        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'laporan',
            action: 'export',
            title: 'Export Laporan Excel',
            message: "{$actorName} mengunduh laporan penjualan Excel (periode: {$data['period']}).",
            targetRole: 'Owner',
            metadata: ['format' => 'xlsx', 'period' => $data['period']]
        );

        $binary = Excel::raw(
            new ReportExport($data['salesChart']),
            \Maatwebsite\Excel\Excel::XLSX
        );

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="laporan-kedai-karo.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // ==========================================
    // 3. EXPORT PDF
    // ==========================================

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);
        $actorName = auth('owner')->user()?->name ?? auth()->user()?->name ?? 'Owner';

        ActivityNotificationService::log(
            actorRole: 'Owner',
            actorName: $actorName,
            category: 'laporan',
            action: 'export',
            title: 'Export Laporan PDF',
            message: "{$actorName} mengunduh laporan penjualan PDF (periode: {$data['period']}).",
            targetRole: 'Owner',
            metadata: ['format' => 'pdf', 'period' => $data['period']]
        );

        $pdf = Pdf::loadView(
            'owner.reports.pdf',
            $data
        );

        return $pdf->download('laporan-kedai-karo.pdf');
    }

    // ==========================================
    // 4. MENGAMBIL DATA LAPORAN
    // ==========================================

    private function getReportData(Request $request)
    {
        // VALIDASI FILTER

        $request->validate([
            'period' => 'nullable|in:today,week,month',
            'chart' => 'nullable|in:7,30,custom',
            'start_date' => 'required_if:chart,custom|nullable|date',
            'end_date' => 'required_if:chart,custom|nullable|date|after_or_equal:start_date',
        ]);

        $today = Carbon::today();

        $period = $request->period ?? 'today';
        $chartPeriod = $request->chart ?? '7';

        // MENENTUKAN PERIODE LAPORAN

        if ($period === 'week') {
            $startDate = $today->copy()->startOfWeek();
            $endDate = $today->copy()->endOfWeek();
        } elseif ($period === 'month') {
            $startDate = $today->copy()->startOfMonth();
            $endDate = $today->copy()->endOfMonth();
        } else {
            $startDate = $today->copy()->startOfDay();
            $endDate = $today->copy()->endOfDay();
        }

        // TOTAL PENDAPATAN

        $transactions = DB::table('transactions')
            ->whereBetween('transaction_at', [
                $startDate,
                $endDate
            ])
            ->where('payment_status', 'Berhasil');

        $totalRevenue = (clone $transactions)->sum('amount');

        // TOTAL TRANSAKSI

        $totalTransactions = (clone $transactions)->count();

        // RATA-RATA TRANSAKSI

        $averageTransaction = $totalTransactions > 0
            ? $totalRevenue / $totalTransactions
            : 0;

        // MENU TERLARIS

        $bestMenu = DB::table('order_items')
            ->join(
                'menus',
                'order_items.menu_id',
                '=',
                'menus.id'
            )
            ->join(
                'orders',
                'order_items.order_id',
                '=',
                'orders.id'
            )
            ->whereExists(function ($query) use (
                $startDate,
                $endDate
            ) {
                $query->select(DB::raw(1))
                    ->from('transactions')
                    ->whereColumn(
                        'transactions.order_id',
                        'orders.id'
                    )
                    ->where('transactions.payment_status', 'Berhasil')
                    ->whereBetween('transactions.transaction_at', [
                        $startDate,
                        $endDate
                    ]);
            })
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
            ->first();

        // MENENTUKAN PERIODE GRAFIK

        if ($chartPeriod === '30') {
            $chartStart = $today->copy()->subDays(29);
            $chartEnd = $today->copy();
        } elseif ($chartPeriod === 'custom') {
            $chartStart = Carbon::parse(
                $request->start_date
            )->startOfDay();

            $chartEnd = Carbon::parse(
                $request->end_date
            )->endOfDay();
        } else {
            $chartStart = $today->copy()->subDays(6);
            $chartEnd = $today->copy();
        }

        // MENGAMBIL DATA GRAFIK

        $dailySales = DB::table('transactions')
            ->selectRaw(
                'DATE(transaction_at) as sale_date,
                SUM(amount) as total'
            )
            ->whereBetween('transaction_at', [
                $chartStart,
                $chartEnd
            ])
            ->where('payment_status', 'Berhasil')
            ->groupBy(DB::raw('DATE(transaction_at)'))
            ->pluck('total', 'sale_date');

        // MENYIAPKAN DATA GRAFIK

        $salesChart = collect();

        $currentDate = $chartStart->copy()->startOfDay();
        $lastDate = $chartEnd->copy()->startOfDay();

        while ($currentDate->lte($lastDate)) {

            $dateKey = $currentDate->toDateString();

            $salesChart->push([
                'label' => $currentDate
                    ->locale('id')
                    ->translatedFormat('d M'),

                'date' => $dateKey,

                'total' => (float) (
                    $dailySales[$dateKey] ?? 0
                ),
            ]);

            $currentDate->addDay();
        }

        // MENGEMBALIKAN SEMUA DATA

        return compact(
            'period',
            'chartPeriod',
            'startDate',
            'endDate',
            'chartStart',
            'chartEnd',
            'totalRevenue',
            'totalTransactions',
            'averageTransaction',
            'bestMenu',
            'salesChart'
        );
    }
}
