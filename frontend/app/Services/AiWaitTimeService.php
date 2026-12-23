<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AiWaitTimeService
{
    /**
     * AI Order Volume & Wait-Time Estimator (SRS F15 & NF09).
     */
    public static function estimateForOrder(?Order $order = null): array
    {
        if ($order && in_array($order->order_status, ['Siap Saji', 'Selesai'], true)) {
            return [
                'estimated_minutes' => 0,
                'active_orders' => self::countActiveOrders(),
                'orders_ahead' => 0,
                'data_sufficient' => true,
                'note' => $order->order_status === 'Selesai'
                    ? 'Pesanan telah selesai disajikan.'
                    : 'Pesanan sudah siap disajikan!',
            ];
        }

        if ($order && $order->order_status === 'Dibatalkan') {
            return [
                'estimated_minutes' => 0,
                'active_orders' => self::countActiveOrders(),
                'orders_ahead' => 0,
                'data_sufficient' => true,
                'note' => 'Pesanan dibatalkan.',
            ];
        }

        $activeOrders = self::countActiveOrders();

        $ordersAheadQuery = DB::table('orders')
            ->whereIn('order_status', ['Menunggu', 'Diproses']);

        if ($order) {
            $ordersAheadQuery->where('id', '!=', $order->id)
                ->where('ordered_at', '<=', $order->ordered_at);
        }

        $ordersAhead = $ordersAheadQuery->count();

        // Hitung durasi layanan historis (Menunggu -> Siap Saji / Selesai) di PHP agar kompatibel SQLite & MySQL
        $historyRows = DB::table('order_status_histories')
            ->whereIn('status', ['Menunggu', 'Siap Saji', 'Selesai'])
            ->orderBy('changed_at')
            ->get()
            ->groupBy('order_id');

        $durations = [];
        foreach ($historyRows as $rows) {
            $start = $rows->firstWhere('status', 'Menunggu');
            $finish = $rows->firstWhere('status', 'Siap Saji') ?? $rows->firstWhere('status', 'Selesai');
            if ($start && $finish) {
                $minutes = Carbon::parse($start->changed_at)->diffInMinutes(Carbon::parse($finish->changed_at));
                if ($minutes >= 1 && $minutes <= 90) {
                    $durations[] = $minutes;
                }
            }
        }

        $dataSufficient = count($durations) >= 3;
        $itemCount = $order ? (int) $order->items()->sum('quantity') : 1;

        if ($dataSufficient) {
            $avgDuration = array_sum($durations) / count($durations);
            $estimatedMinutes = (int) round(max(4, min(60, ($avgDuration * 0.7) + ($ordersAhead * 3.5) + min(8, $itemCount))));
            $note = "Perkiraan waktu tunggu berdasarkan {$activeOrders} pesanan aktif dan rata-rata durasi layanan historis.";
        } else {
            $estimatedMinutes = (int) max(5, min(45, 7 + ($ordersAhead * 4) + min(6, $itemCount)));
            $note = "Perkiraan waktu tunggu dihitung dari {$activeOrders} pesanan aktif di dapur (data durasi historis masih terbatas).";
        }

        if ($order && $order->order_status === 'Diproses') {
            $estimatedMinutes = max(3, (int) round($estimatedMinutes * 0.7));
        }

        self::recordWaitTimeLog($activeOrders, $ordersAhead, $estimatedMinutes, $dataSufficient);

        return [
            'estimated_minutes' => $estimatedMinutes,
            'active_orders' => $activeOrders,
            'orders_ahead' => $ordersAhead,
            'data_sufficient' => $dataSufficient,
            'note' => $note,
        ];
    }

    private static function countActiveOrders(): int
    {
        return (int) DB::table('orders')
            ->whereIn('order_status', ['Menunggu', 'Diproses'])
            ->count();
    }

    private static function recordWaitTimeLog(
        int $activeOrders,
        int $ordersAhead,
        int $estimatedMinutes,
        bool $dataSufficient
    ): void {
        if (!Schema::hasTable('ai_data') || !Schema::hasTable('ai_results')) {
            return;
        }

        try {
            $now = now();
            DB::table('ai_data')->insert([
                'data_type' => 'order_queue_snapshot',
                'source_description' => "Active orders: {$activeOrders}, Orders ahead: {$ordersAhead}",
                'recorded_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('ai_results')->insert([
                'result_type' => 'wait_time_estimator',
                'result_data' => json_encode([
                    'active_orders' => $activeOrders,
                    'orders_ahead' => $ordersAhead,
                    'estimated_minutes' => $estimatedMinutes,
                    'data_sufficient' => $dataSufficient,
                ]),
                'generated_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (\Throwable) {
            // Abaikan error log agar tidak mengganggu halaman status pesanan
        }
    }
}
