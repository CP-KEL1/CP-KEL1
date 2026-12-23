<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RestaurantSetting;
use App\Models\Transaction;
use App\Services\ActivityNotificationService;
use App\Services\PaymentBarcodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $allOrders = Order::with(['diningTable', 'items.menu', 'transaction'])
            ->where('order_status', '!=', 'Dibatalkan')
            ->orderByDesc('ordered_at')
            ->get();

        $allCount = $allOrders->count();
        $paidCount = $allOrders->filter(
            fn (Order $order) => strtolower($order->transaction?->payment_status ?? '') === 'berhasil'
        )->count();
        $unpaidCount = $allCount - $paidCount;

        $filter = in_array($request->query('filter'), ['all', 'unpaid', 'paid'], true)
            ? $request->query('filter')
            : 'all';

        $orders = $allOrders->filter(function (Order $order) use ($filter, $request) {
            $isPaid = strtolower($order->transaction?->payment_status ?? '') === 'berhasil';

            if ($filter === 'unpaid' && $isPaid) {
                return false;
            }
            if ($filter === 'paid' && !$isPaid) {
                return false;
            }

            if ($request->filled('search')) {
                $kw = mb_strtolower(trim($request->string('search')->toString()));
                $haystack = mb_strtolower(implode(' ', [
                    $order->order_number ?? '',
                    $order->customer_name ?? '',
                    $order->diningTable?->table_number ?? '',
                    'Meja ' . ($order->diningTable?->table_number ?? ''),
                    $order->transaction?->payment_method ?? '',
                    $order->transaction?->payment_status ?? '',
                ]));

                return str_contains($haystack, $kw);
            }

            return true;
        })->sortBy(function (Order $order) {
            $isPaid = strtolower($order->transaction?->payment_status ?? '') === 'berhasil';
            $timestamp = $order->ordered_at ? $order->ordered_at->getTimestamp() : 0;

            return sprintf('%d-%010d', $isPaid ? 1 : 0, 9999999999 - $timestamp);
        })->values();

        $selectedOrder = null;
        if ($request->filled('order_id')) {
            $targetId = (int) $request->query('order_id');
            $selectedOrder = $orders->firstWhere('id', $targetId)
                ?? $allOrders->firstWhere('id', $targetId)
                ?? Order::with(['diningTable', 'items.menu', 'transaction'])->find($targetId);
        } else {
            $selectedOrder = $orders->first(
                fn (Order $order) => strtolower($order->transaction?->payment_status ?? '') !== 'berhasil'
            ) ?? $orders->first();
        }

        $lastPaidAmount = $selectedOrder
            ? session('kasir_paid_amount_' . $selectedOrder->id)
            : null;

        $kasirQrisBarcode = null;
        $kasirTransferBarcode = null;
        if ($selectedOrder) {
            $tableLabel = $selectedOrder->diningTable?->table_number ?? 'Tanpa Meja';
            $kasirQrisBarcode = PaymentBarcodeService::generate(
                'QRIS',
                $selectedOrder->order_number,
                $tableLabel,
                (float) $selectedOrder->total_amount
            );
            $kasirTransferBarcode = PaymentBarcodeService::generate(
                'Transfer',
                $selectedOrder->order_number,
                $tableLabel,
                (float) $selectedOrder->total_amount
            );
        }

        $transaksi = Transaction::with('order')
            ->latest('transaction_at')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.transactions.index', compact(
            'orders',
            'selectedOrder',
            'allCount',
            'unpaidCount',
            'paidCount',
            'filter',
            'lastPaidAmount',
            'transaksi',
            'kasirQrisBarcode',
            'kasirTransferBarcode'
        ));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:Tunai,QRIS,Transfer,Kartu Debit',
            'payment_status' => 'nullable|in:Berhasil,Menunggu,Gagal',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $order->load(['transaction', 'diningTable']);

        if (
            in_array($order->payment_method, ['QRIS', 'Transfer'], true)
            || in_array($validated['payment_method'], ['QRIS', 'Transfer'], true)
        ) {
            return back()->with('error', 'Pembayaran QRIS/Transfer diproses otomatis (Menunggu / Lunas) dan tidak dapat diubah secara manual oleh kasir.');
        }

        if (
            $order->transaction
            && strtolower($order->transaction->payment_status ?? '') === 'berhasil'
        ) {
            return back()->with('error', 'Pesanan ini sudah memiliki transaksi pembayaran berhasil.');
        }

        $paymentStatus = $validated['payment_status'] ?? 'Berhasil';
        $totalAmount = (float) $order->total_amount;
        $paidAmount = $request->filled('paid_amount')
            ? (float) $validated['paid_amount']
            : $totalAmount;

        if (
            $validated['payment_method'] === 'Tunai'
            && $request->filled('paid_amount')
            && $paymentStatus === 'Berhasil'
            && $paidAmount < $totalAmount
        ) {
            return back()->with('error', 'Nominal uang diterima kurang dari total tagihan.');
        }

        $transaction = Transaction::updateOrCreate(
            ['order_id' => $order->id],
            [
                'transaction_at' => now(),
                'amount' => $order->total_amount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
            ]
        );

        session()->put('kasir_paid_amount_' . $order->id, $paidAmount);

        if ($paymentStatus === 'Berhasil' && $order->order_status === 'Menunggu') {
            $order->update(['order_status' => 'Diproses']);

            DB::table('order_status_histories')->insert([
                'order_id' => $order->id,
                'status' => 'Diproses',
                'changed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $actorName = auth('kasir')->user()?->name ?? auth()->user()?->name ?? 'Kasir';
        $isSuccess = $paymentStatus === 'Berhasil';
        $formattedAmount = ActivityNotificationService::formatRupiah($order->total_amount);

        ActivityNotificationService::log(
            actorRole: 'Kasir',
            actorName: $actorName,
            category: 'transaksi',
            action: $isSuccess ? 'payment_success' : 'payment',
            title: $isSuccess ? 'Transaksi Pembayaran Berhasil' : 'Transaksi Pembayaran',
            message: $isSuccess
                ? "Pembayaran {$validated['payment_method']} untuk pesanan {$order->order_number} sebesar {$formattedAmount} berhasil diproses oleh {$actorName}."
                : "{$actorName} mencatat pembayaran {$validated['payment_method']} ({$paymentStatus}) untuk pesanan {$order->order_number} sebesar {$formattedAmount}.",
            targetRole: 'All',
            referenceType: 'transaction',
            referenceId: $transaction->id,
            metadata: [
                'order_number' => $order->order_number,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'amount' => (float) $order->total_amount,
                'paid_amount' => $paidAmount,
                'qr_code' => $order->diningTable?->qr_code,
            ]
        );

        $message = "Pembayaran pesanan {$order->order_number} ({$paymentStatus}) berhasil disimpan.";

        if ($request->input('redirect_to') === 'transactions') {
            return redirect()
                ->route('kasir.transactions.index', ['order_id' => $order->id])
                ->with('success', $message);
        }

        return back()->with('success', $message);
    }

    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:Berhasil,Menunggu,Gagal',
        ]);

        $transaction->load('order.diningTable');

        if (
            in_array($transaction->payment_method, ['QRIS', 'Transfer'], true)
            || in_array($transaction->order?->payment_method, ['QRIS', 'Transfer'], true)
        ) {
            return back()->with('error', 'Status pembayaran QRIS/Transfer diperbarui otomatis (Menunggu / Lunas) dan tidak dapat diubah secara manual.');
        }

        $oldStatus = $transaction->payment_status;
        $newStatus = $validated['payment_status'];

        $transaction->update([
            'payment_status' => $newStatus,
        ]);

        $orderNumber = $transaction->order?->order_number ?? ('Pesanan #' . $transaction->order_id);
        $actorName = auth('kasir')->user()?->name ?? auth()->user()?->name ?? 'Kasir';
        $isSuccess = $newStatus === 'Berhasil';
        $formattedAmount = ActivityNotificationService::formatRupiah($transaction->amount);

        ActivityNotificationService::log(
            actorRole: 'Kasir',
            actorName: $actorName,
            category: 'transaksi',
            action: $isSuccess ? 'payment_success' : 'status_change',
            title: $isSuccess ? 'Transaksi Pembayaran Berhasil' : 'Status Pembayaran Diperbarui',
            message: $isSuccess
                ? "Pembayaran {$transaction->payment_method} untuk pesanan {$orderNumber} sebesar {$formattedAmount} berhasil dikonfirmasi oleh {$actorName}."
                : "{$actorName} mengubah status pembayaran {$orderNumber} dari {$oldStatus} menjadi {$newStatus}.",
            targetRole: 'All',
            referenceType: 'transaction',
            referenceId: $transaction->id,
            metadata: [
                'order_number' => $orderNumber,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'payment_method' => $transaction->payment_method,
                'amount' => (float) $transaction->amount,
                'payment_status' => $newStatus,
                'qr_code' => $transaction->order?->diningTable?->qr_code,
            ]
        );

        return back()->with('success', "Status transaksi {$orderNumber} diperbarui menjadi {$newStatus}.");
    }

    public function receipt(Request $request, Transaction $transaction): View
    {
        $transaction->load(['order.diningTable', 'order.items.menu']);
        $order = $transaction->order;
        $receiptType = $request->query('type') === 'dapur' ? 'dapur' : 'pelanggan';
        $restaurantSetting = RestaurantSetting::first();

        $totalAmount = (float) $transaction->amount;
        $paidAmount = $request->filled('paid_amount')
            ? (float) $request->query('paid_amount')
            : (float) session('kasir_paid_amount_' . $transaction->order_id, $totalAmount);

        if ($paidAmount < $totalAmount) {
            $paidAmount = $totalAmount;
        }

        $changeAmount = max(0, $paidAmount - $totalAmount);

        return view('kasir.transactions.receipt', compact(
            'order',
            'transaction',
            'restaurantSetting',
            'paidAmount',
            'changeAmount',
            'receiptType'
        ));
    }

    public function kitchenReceipt(Request $request, Order $order): View
    {
        $order->load(['diningTable', 'items.menu', 'transaction']);
        $transaction = $order->transaction;
        $receiptType = 'dapur';
        $restaurantSetting = RestaurantSetting::first();
        $paidAmount = (float) ($transaction?->amount ?? 0);
        $changeAmount = 0.0;

        return view('kasir.transactions.receipt', compact(
            'order',
            'transaction',
            'restaurantSetting',
            'paidAmount',
            'changeAmount',
            'receiptType'
        ));
    }
}
