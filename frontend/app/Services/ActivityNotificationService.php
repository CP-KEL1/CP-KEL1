<?php

namespace App\Services;

use App\Models\ActivityNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class ActivityNotificationService
{
    private static ?bool $tableExists = null;

    public static function resetTableCache(): void
    {
        self::$tableExists = null;
    }

    public static function log(
        string $actorRole,
        string $actorName,
        string $category,
        string $action,
        string $title,
        string $message,
        string $targetRole = 'All',
        ?string $referenceType = null,
        ?int $referenceId = null,
        array $metadata = []
    ): ?ActivityNotification {
        if (self::$tableExists === null) {
            self::$tableExists = Schema::hasTable('activity_notifications');
        }

        if (!self::$tableExists) {
            return null;
        }

        return ActivityNotification::create([
            'actor_role' => $actorRole,
            'actor_name' => $actorName,
            'target_role' => $targetRole,
            'category' => $category,
            'action' => $action,
            'title' => $title,
            'message' => $message,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'metadata' => $metadata ?: null,
            'is_read_owner' => false,
            'is_read_kasir' => false,
        ]);
    }

    public static function formatRupiah(float|int|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    public static function applyOwnerPreferences(Builder $query, ?User $owner): Builder
    {
        if (!$owner) {
            return $query;
        }

        if ($owner->notify_new_orders === false) {
            $query->where(function (Builder $q) {
                $q->where('category', '!=', 'pesanan')
                    ->where('action', '!=', 'checkout');
            });
        }

        if ($owner->notify_low_stock === false) {
            $query->where('category', '!=', 'stok_menipis');
        }

        if ($owner->notify_successful_transactions === false) {
            $query->where('category', '!=', 'transaksi');
        }

        if ($owner->notify_daily_reports === false) {
            $query->where('category', '!=', 'laporan');
        }

        return $query;
    }

    public static function serialize(ActivityNotification $item, string $viewerRole): array
    {
        $isRead = match (strtolower($viewerRole)) {
            'owner' => (bool) $item->is_read_owner,
            'kasir' => (bool) $item->is_read_kasir,
            default => false,
        };

        return [
            'id' => $item->id,
            'actor_role' => $item->actor_role,
            'actor_name' => $item->actor_name,
            'category' => $item->category,
            'action' => $item->action,
            'icon' => $item->icon(),
            'title' => $item->title,
            'message' => $item->message,
            'metadata' => $item->metadata ?? [],
            'is_read' => $isRead,
            'created_at_human' => $item->created_at
                ? $item->created_at->locale('id')->diffForHumans()
                : '-',
            'created_at_formatted' => $item->created_at
                ? $item->created_at->format('d/m/Y H:i')
                : '-',
            'created_at_full' => $item->created_at
                ? $item->created_at->format('d/m/Y H:i:s')
                : '-',
        ];
    }
}
