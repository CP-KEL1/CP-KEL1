<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AiStockDemandService
{
    /**
     * AI Stock Demand Prediction (SRS F16 & NF09).
     * Memperkirakan kebutuhan stok menu dan bahan baku berbasis Weighted Moving Average
     * dari data historis transaksi/pesanan (14 hari terakhir) + safety buffer 20%.
     */
    public static function predict(int $horizonDays = 7, int $historyDays = 14): array
    {
        $horizonDays = in_array($horizonDays, [3, 7, 14], true) ? $horizonDays : 7;
        $historyDays = max(7, min(60, $historyDays));

        $now = Carbon::now();
        $historyStart = $now->copy()->subDays($historyDays)->startOfDay();
        $recentStart = $now->copy()->subDays(7)->startOfDay();

        $orderRows = DB::table('orders')
            ->where('order_status', '!=', 'Dibatalkan')
            ->where('ordered_at', '>=', $historyStart->toDateTimeString())
            ->select('id', 'ordered_at')
            ->get();

        $historicalOrdersCount = $orderRows->count();
        $dataSufficient = $historicalOrdersCount >= 3;

        $activeHistoryDays = 1;
        if ($orderRows->isNotEmpty()) {
            $earliest = $orderRows->min('ordered_at');
            $diff = Carbon::parse($earliest)->startOfDay()->diffInDays($now->copy()->startOfDay()) + 1;
            $activeHistoryDays = max(1, min(7, (int) $diff));
        }

        $itemRows = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.order_status', '!=', 'Dibatalkan')
            ->where('orders.ordered_at', '>=', $historyStart->toDateTimeString())
            ->select('order_items.menu_id', 'order_items.quantity', 'orders.ordered_at')
            ->get();

        $soldRecentByMenu = [];
        $soldPreviousByMenu = [];

        foreach ($itemRows as $row) {
            $menuId = (int) $row->menu_id;
            $qty = (int) $row->quantity;
            $orderedAt = Carbon::parse($row->ordered_at);

            if ($orderedAt->gte($recentStart)) {
                $soldRecentByMenu[$menuId] = ($soldRecentByMenu[$menuId] ?? 0) + $qty;
            } else {
                $soldPreviousByMenu[$menuId] = ($soldPreviousByMenu[$menuId] ?? 0) + $qty;
            }
        }

        $menus = Menu::with('category')->orderBy('name')->get();
        $predictions = [];

        $criticalCount = 0;
        $warningCount = 0;
        $safeCount = 0;
        $totalPredictedUnits = 0;
        $totalRecommendedRestock = 0;

        foreach ($menus as $menu) {
            $menuId = (int) $menu->id;
            $currentStock = max(0, (int) $menu->stock);
            $soldRecent = (int) ($soldRecentByMenu[$menuId] ?? 0);
            $soldPrevious = (int) ($soldPreviousByMenu[$menuId] ?? 0);
            $soldTotal = $soldRecent + $soldPrevious;

            if ($soldRecent > 0 || $soldPrevious > 0) {
                $dailyRecent = $soldRecent / ($soldPrevious > 0 ? 7 : $activeHistoryDays);
                $dailyPrev = $soldPrevious / 7;
                $avgDaily = $soldPrevious > 0
                    ? ($dailyRecent * 0.65) + ($dailyPrev * 0.35)
                    : $dailyRecent;
            } else {
                $avgDaily = 0.0;
            }

            if ($soldPrevious === 0 && $soldRecent > 0) {
                $trend = 'up';
            } elseif ($soldRecent > $soldPrevious * 1.15) {
                $trend = 'up';
            } elseif ($soldPrevious > 0 && $soldRecent < $soldPrevious * 0.85) {
                $trend = 'down';
            } else {
                $trend = 'stable';
            }

            $predictedDemand = $avgDaily > 0 ? (int) ceil($avgDaily * $horizonDays) : 0;
            $safetyTarget = (int) ceil($predictedDemand * 1.2);
            $recommendedRestock = $predictedDemand > 0
                ? max(0, $safetyTarget - $currentStock)
                : ($currentStock <= 0 ? 10 : 0);

            if ($currentStock <= 0) {
                $daysRemaining = 0.0;
            } elseif ($avgDaily > 0) {
                $daysRemaining = round($currentStock / $avgDaily, 1);
            } else {
                $daysRemaining = null;
            }

            if ($currentStock <= 0 || ($daysRemaining !== null && $daysRemaining <= 2) || ($recommendedRestock > 0 && $currentStock < $predictedDemand)) {
                $status = 'kritis';
                $statusLabel = 'Segera Restok';
                $priority = 1;
                $criticalCount++;
            } elseif ($currentStock <= 100 || $recommendedRestock > 0 || ($daysRemaining !== null && $daysRemaining <= $horizonDays)) {
                $status = 'waspada';
                $statusLabel = 'Siapkan Stok';
                $priority = 2;
                $warningCount++;
            } else {
                $status = 'aman';
                $statusLabel = 'Aman';
                $priority = 3;
                $safeCount++;
            }

            $totalPredictedUnits += $predictedDemand;
            $totalRecommendedRestock += $recommendedRestock;

            $categoryName = $menu->category?->name ?? 'Menu';

            $predictions[] = [
                'menu_id' => $menuId,
                'name' => $menu->name,
                'category_name' => $categoryName,
                'current_stock' => $currentStock,
                'sold_recent' => $soldRecent,
                'sold_previous' => $soldPrevious,
                'sold_in_period' => $soldTotal,
                'avg_daily' => round($avgDaily, 1),
                'predicted_demand' => $predictedDemand,
                'safety_target' => $safetyTarget,
                'recommended_restock' => $recommendedRestock,
                'days_remaining' => $daysRemaining,
                'trend' => $trend,
                'status' => $status,
                'status_label' => $statusLabel,
                'priority' => $priority,
                'ingredient_hint' => self::guessIngredients($menu->name, $categoryName),
            ];
        }

        usort($predictions, function (array $a, array $b) {
            if ($a['priority'] !== $b['priority']) {
                return $a['priority'] <=> $b['priority'];
            }
            if ($a['recommended_restock'] !== $b['recommended_restock']) {
                return $b['recommended_restock'] <=> $a['recommended_restock'];
            }
            if ($a['predicted_demand'] !== $b['predicted_demand']) {
                return $b['predicted_demand'] <=> $a['predicted_demand'];
            }
            return $a['current_stock'] <=> $b['current_stock'];
        });

        $summary = [
            'critical_count' => $criticalCount,
            'warning_count' => $warningCount,
            'safe_count' => $safeCount,
            'total_predicted_units' => $totalPredictedUnits,
            'total_recommended_restock' => $totalRecommendedRestock,
        ];

        self::recordSnapshot($horizonDays, $historyDays, $historicalOrdersCount, $dataSufficient, $summary);

        return [
            'horizon_days' => $horizonDays,
            'history_days' => $historyDays,
            'historical_orders_count' => $historicalOrdersCount,
            'data_sufficient' => $dataSufficient,
            'method_label' => 'Weighted Moving Average • +20% Safety Buffer',
            'disclaimer' => 'Hasil prediksi AI merupakan perkiraan berbasis data historis transaksi untuk mendukung keputusan Owner, bukan jumlah stok pasti.',
            'summary' => $summary,
            'predictions' => $predictions,
        ];
    }

    private static function guessIngredients(string $menuName, string $categoryName): string
    {
        $name = mb_strtolower($menuName);
        $cat = mb_strtolower($categoryName);

        if (str_contains($name, 'nasi')) {
            return 'Beras, telur, sayuran, bumbu tumis';
        }
        if (str_contains($name, 'mie') || str_contains($name, 'kwetiau') || str_contains($name, 'bihun')) {
            return 'Mie/bihun, bumbu rempah, sayuran';
        }
        if (str_contains($name, 'soto') || str_contains($name, 'gulai') || str_contains($name, 'sop')) {
            return 'Ayam/daging, kuah santan & rempah';
        }
        if (str_contains($name, 'ayam') || str_contains($name, 'ikan') || str_contains($name, 'rendang')) {
            return 'Protein utama, minyak goreng, bumbu';
        }
        if (str_contains($cat, 'minum') || str_contains($name, 'jus') || str_contains($name, 'teh') || str_contains($name, 'kopi') || str_contains($name, 'es ')) {
            return 'Bahan minuman, gula, es batu';
        }
        if (str_contains($name, 'kentang') || str_contains($name, 'singkong') || str_contains($cat, 'cemil') || str_contains($cat, 'snack')) {
            return 'Bahan camilan, bumbu & minyak goreng';
        }

        return 'Bahan baku utama & pelengkap porsi';
    }

    private static function recordSnapshot(
        int $horizonDays,
        int $historyDays,
        int $historicalOrdersCount,
        bool $dataSufficient,
        array $summary
    ): void {
        if (!Schema::hasTable('ai_data') || !Schema::hasTable('ai_results')) {
            return;
        }

        try {
            $now = now();
            DB::table('ai_data')->insert([
                'data_type' => 'stock_demand_history',
                'source_description' => "Orders: {$historicalOrdersCount}, History: {$historyDays}d, Horizon: {$horizonDays}d",
                'recorded_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('ai_results')->insert([
                'result_type' => 'stock_demand_prediction',
                'result_data' => json_encode([
                    'horizon_days' => $horizonDays,
                    'history_days' => $historyDays,
                    'historical_orders_count' => $historicalOrdersCount,
                    'data_sufficient' => $dataSufficient,
                    'summary' => $summary,
                ]),
                'generated_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (\Throwable) {
            // Abaikan error log agar dashboard tetap tampil lancar
        }
    }
}
