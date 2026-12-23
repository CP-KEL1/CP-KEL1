<?php

namespace App\Http\Controllers;

use App\Models\ActivityNotification;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\ActivityNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function ownerIndex(Request $request): View
    {
        $owner = auth('owner')->user() ?? auth()->user();

        $query = ActivityNotification::forOwner();
        ActivityNotificationService::applyOwnerPreferences($query, $owner);

        if ($request->stock_condition === 'habis') {
            $query->where('title', 'like', '%Habis%');
        } elseif ($request->stock_condition === 'menipis') {
            $query->where('title', 'like', '%Menipis%');
        }

        if ($request->status === 'unread') {
            $query->where('is_read_owner', false);
        } elseif ($request->status === 'read') {
            $query->where('is_read_owner', true);
        }

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('message', 'like', "%{$keyword}%");
            });
        }

        $notifications = $query->latest('id')
            ->paginate(15)
            ->withQueryString();

        $baseQuery = ActivityNotification::forOwner();
        ActivityNotificationService::applyOwnerPreferences($baseQuery, $owner);

        $totalCount = (clone $baseQuery)->count();
        $unreadCount = (clone $baseQuery)->where('is_read_owner', false)->count();
        $lowStockMenusCount = Menu::whereBetween('stock', [1, 100])->count();
        $outOfStockMenusCount = Menu::where('stock', '<=', 0)->count();

        return view('owner.notifications.index', compact(
            'notifications',
            'totalCount',
            'unreadCount',
            'lowStockMenusCount',
            'outOfStockMenusCount'
        ));
    }

    public function ownerFeed(Request $request): JsonResponse
    {
        $owner = auth('owner')->user() ?? auth()->user();

        $baseQuery = ActivityNotification::forOwner();
        ActivityNotificationService::applyOwnerPreferences($baseQuery, $owner);

        $unreadCount = (clone $baseQuery)->where('is_read_owner', false)->count();
        $latestId = (int) ((clone $baseQuery)->max('id') ?? 0);

        $recent = (clone $baseQuery)
            ->latest('id')
            ->limit(12)
            ->get()
            ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'owner'))
            ->values();

        $afterId = $request->integer('after_id', 0);
        $newItems = [];

        if ($afterId > 0) {
            $newItems = (clone $baseQuery)
                ->where('id', '>', $afterId)
                ->orderBy('id')
                ->limit(10)
                ->get()
                ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'owner'))
                ->values();
        }

        return response()->json([
            'unread_count' => $unreadCount,
            'latest_id' => $latestId,
            'notifications' => $recent,
            'new_items' => $newItems,
        ]);
    }

    public function ownerMarkRead(Request $request, ActivityNotification $notification): JsonResponse|RedirectResponse
    {
        if ($notification->category !== 'stok_menipis') {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Notifikasi tidak ditemukan.'], 404);
            }

            return back();
        }

        $notification->update(['is_read_owner' => true]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function ownerMarkAllRead(Request $request): JsonResponse|RedirectResponse
    {
        ActivityNotification::forOwner()
            ->where('is_read_owner', false)
            ->update(['is_read_owner' => true]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    public function kasirIndex(Request $request): Response|View
    {
        $query = ActivityNotification::forKasir();

        if (in_array($request->category, ['pesanan', 'transaksi'], true)) {
            $query->where('category', $request->category);
        }

        if ($request->status === 'unread') {
            $query->where('is_read_kasir', false);
        } elseif ($request->status === 'read') {
            $query->where('is_read_kasir', true);
        }

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('message', 'like', "%{$keyword}%");
            });
        }

        $notifications = $query->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalCount = ActivityNotification::forKasir()->count();
        $unreadCount = ActivityNotification::forKasir()->where('is_read_kasir', false)->count();
        $newOrderCount = ActivityNotification::forKasir()->where('category', 'pesanan')->count();
        $paidTransactionCount = ActivityNotification::forKasir()->where('category', 'transaksi')->count();

        return response()
            ->view('kasir.notifications.index', compact(
                'notifications',
                'totalCount',
                'unreadCount',
                'newOrderCount',
                'paidTransactionCount'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function kasirOpen(ActivityNotification $notification): RedirectResponse
    {
        if (!ActivityNotification::forKasir()->whereKey($notification->id)->exists()) {
            return redirect()->route('kasir.notifications.index');
        }

        if (!$notification->is_read_kasir) {
            $notification->update(['is_read_kasir' => true]);
        }

        if ($notification->category === 'transaksi') {
            $orderId = $notification->reference_id
                ? Transaction::whereKey($notification->reference_id)->value('order_id')
                : null;

            if (!$orderId && !empty($notification->metadata['order_number'])) {
                $orderId = Order::where('order_number', $notification->metadata['order_number'])->value('id');
            }

            return redirect()->route('kasir.transactions.index', $orderId ? ['order_id' => $orderId] : []);
        }

        $orderNumber = $notification->metadata['order_number']
            ?? ($notification->reference_id
                ? Order::whereKey($notification->reference_id)->value('order_number')
                : null);

        return redirect()->route('kasir.orders.index', $orderNumber ? ['search' => $orderNumber] : []);
    }

    public function kasirFeed(Request $request): JsonResponse
    {
        $baseQuery = ActivityNotification::forKasir();

        $totalCount = (clone $baseQuery)->count();
        $unreadCount = (clone $baseQuery)->where('is_read_kasir', false)->count();
        $newOrderCount = (clone $baseQuery)->where('category', 'pesanan')->count();
        $paidTransactionCount = (clone $baseQuery)->where('category', 'transaksi')->count();
        $unreadIds = (clone $baseQuery)
            ->where('is_read_kasir', false)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values();
        $latestId = (int) ((clone $baseQuery)->max('id') ?? 0);

        $recent = (clone $baseQuery)
            ->latest('id')
            ->limit(12)
            ->get()
            ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'kasir'))
            ->values();

        $afterId = $request->integer('after_id', 0);
        $newItems = [];

        if ($afterId > 0) {
            $newItems = (clone $baseQuery)
                ->where('id', '>', $afterId)
                ->orderBy('id')
                ->limit(10)
                ->get()
                ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'kasir'))
                ->values();
        }

        return response()->json([
            'total_count' => $totalCount,
            'unread_count' => $unreadCount,
            'new_order_count' => $newOrderCount,
            'paid_transaction_count' => $paidTransactionCount,
            'unread_ids' => $unreadIds,
            'open_url_base' => url('/kasir/notifikasi'),
            'latest_id' => $latestId,
            'notifications' => $recent,
            'new_items' => $newItems,
        ]);
    }

    public function kasirMarkRead(Request $request, ActivityNotification $notification): JsonResponse|RedirectResponse
    {
        if (!ActivityNotification::forKasir()->whereKey($notification->id)->exists()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Notifikasi tidak ditemukan.'], 404);
            }

            return back();
        }

        $notification->update(['is_read_kasir' => true]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function kasirMarkAllRead(Request $request): JsonResponse|RedirectResponse
    {
        ActivityNotification::forKasir()
            ->where('is_read_kasir', false)
            ->update(['is_read_kasir' => true]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    public function customerPriceUpdates(Request $request): JsonResponse
    {
        $afterId = $request->integer('after_id', 0);
        $qrCode = $request->string('qr_code')->toString();

        $priceUpdateRows = ActivityNotification::priceUpdates()
            ->latest('id')
            ->limit(15)
            ->get();

        $latestId = (int) (ActivityNotification::priceUpdates()->max('id') ?? 0);

        $priceUpdates = $priceUpdateRows
            ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'customer'))
            ->values();

        $newUpdates = [];
        if ($afterId > 0) {
            $newUpdates = ActivityNotification::priceUpdates()
                ->where('id', '>', $afterId)
                ->orderBy('id')
                ->limit(10)
                ->get()
                ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'customer'))
                ->values();
        }

        $menus = Menu::query()
            ->select([
                'id',
                'name',
                'price',
                'previous_price',
                'price_updated_at',
                'stock',
                'availability_status',
            ])
            ->get()
            ->mapWithKeys(function (Menu $menu) {
                $hasRecent = $menu->hasRecentPriceUpdate();

                return [
                    $menu->id => [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'price' => (float) $menu->price,
                        'price_formatted' => 'Rp. ' . number_format((float) $menu->price, 0, ',', '.'),
                        'price_formatted_plain' => 'Rp ' . number_format((float) $menu->price, 0, ',', '.'),
                        'previous_price' => $menu->previous_price !== null ? (float) $menu->previous_price : null,
                        'previous_price_formatted' => $menu->previous_price !== null
                            ? 'Rp ' . number_format((float) $menu->previous_price, 0, ',', '.')
                            : null,
                        'has_recent_price_update' => $hasRecent,
                        'price_updated_human' => $menu->price_updated_at
                            ? $menu->price_updated_at->locale('id')->diffForHumans()
                            : null,
                        'stock' => (int) $menu->stock,
                        'availability_status' => $menu->availability_status,
                    ],
                ];
            });

        $tableUpdates = [];
        if ($qrCode !== '') {
            $tableUpdates = ActivityNotification::query()
                ->whereIn('category', ['pesanan', 'transaksi'])
                ->latest('id')
                ->limit(30)
                ->get()
                ->filter(fn (ActivityNotification $item) => ($item->metadata['qr_code'] ?? null) === $qrCode)
                ->take(5)
                ->map(fn (ActivityNotification $item) => ActivityNotificationService::serialize($item, 'customer'))
                ->values();
        }

        return response()->json([
            'latest_id' => $latestId,
            'price_updates' => $priceUpdates,
            'new_updates' => $newUpdates,
            'menus' => $menus,
            'table_updates' => $tableUpdates,
        ]);
    }
}
