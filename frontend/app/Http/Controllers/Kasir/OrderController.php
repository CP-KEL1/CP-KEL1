<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ActivityNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $pesanan = Order::with(['diningTable', 'transaction'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = $request->search;

                $query->where(function ($q) use ($keyword) {
                    $q->where('order_number', 'like', "%{$keyword}%")
                        ->orWhere('customer_name', 'like', "%{$keyword}%")
                        ->orWhere('session_id', 'like', "%{$keyword}%")
                        ->orWhere('order_status', 'like', "%{$keyword}%");
                });
            })
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.orders.index', compact('pesanan'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => 'required|in:Menunggu,Diproses,Siap Saji,Selesai,Dibatalkan',
        ]);

        $oldStatus = $order->order_status;
        $newStatus = $validated['order_status'];

        $order->update([
            'order_status' => $newStatus,
        ]);

        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'status' => $newStatus,
            'changed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $order->load('diningTable');
        $actorName = auth('kasir')->user()?->name ?? auth()->user()?->name ?? 'Kasir';

        ActivityNotificationService::log(
            actorRole: 'Kasir',
            actorName: $actorName,
            category: 'pesanan',
            action: 'status_change',
            title: 'Status Pesanan Diperbarui',
            message: "{$actorName} mengubah status pesanan {$order->order_number} dari {$oldStatus} menjadi {$newStatus}.",
            targetRole: 'All',
            referenceType: 'order',
            referenceId: $order->id,
            metadata: [
                'order_number' => $order->order_number,
                'table_number' => $order->diningTable?->table_number,
                'qr_code' => $order->diningTable?->qr_code,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]
        );

        return back()->with('success', "Status pesanan {$order->order_number} diperbarui menjadi {$newStatus}.");
    }
}
