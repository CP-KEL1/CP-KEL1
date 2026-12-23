<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\ActivityNotificationService;
use App\Services\AiRecommendationService;
use App\Services\AiWaitTimeService;
use App\Services\PaymentBarcodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    private const ADDON_PRICES = [
        'Telur' => 3000,
        'Sosis' => 4000,
        'Nasi Tambah' => 5000,
        'Kerupuk' => 2000,
        'Bakso' => 4000,
        'Extra Es' => 1000,
        'Tambah Susu' => 3000,
        'Jelly / Topping' => 4000,
    ];

    private function cartKey(string $qrCode): string
    {
        return 'customer_cart_' . $qrCode;
    }

    private function recentOrdersKey(string $qrCode): string
    {
        return 'customer_recent_orders_' . $qrCode;
    }

    private function customerNameKey(string $qrCode): string
    {
        return 'customer_name_' . $qrCode;
    }

    /**
     * Menyimpan nama pelanggan ke sesi agar tampil saat checkout & di layar Kasir.
     */
    public function saveCustomerName(Request $request, string $qr_code)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'QR Code meja tidak valid.'], 404);
            }
            return $this->invalidQrResponse($qr_code);
        }

        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:100',
        ], [
            'customer_name.max' => 'Nama pelanggan maksimal 100 karakter.',
        ]);

        $name = trim((string) ($validated['customer_name'] ?? ''));
        $key = $this->customerNameKey($qr_code);

        if ($name !== '') {
            session()->put($key, $name);
        } else {
            session()->forget($key);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'customer_name' => $name,
            ]);
        }

        return back()->with('success', 'Nama pelanggan tersimpan.');
    }

    private function findTable(string $qrCode): ?DiningTable
    {
        return DiningTable::where('qr_code', $qrCode)->first();
    }

    private function invalidQrResponse(string $qrCode)
    {
        return response()->view('customer.invalid-qr', ['qrCode' => $qrCode], 404);
    }

    private function buildCartSummary(string $qrCode): array
    {
        $cartKey = $this->cartKey($qrCode);
        $cart = session()->get($cartKey, []);
        $menuIds = array_keys($cart);

        $menus = Menu::with('category')
            ->whereIn('id', $menuIds)
            ->get();

        $subtotal = 0;
        $unavailableMenuIds = [];
        $priceChanges = [];
        $cartCount = 0;

        foreach ($menuIds as $menuId) {
            $menu = $menus->firstWhere('id', (int) $menuId);
            $quantity = (int) ($cart[$menuId]['quantity'] ?? 0);
            $addonPrice = (float) ($cart[$menuId]['addon_price'] ?? 0);

            if (!$menu) {
                $unavailableMenuIds[] = $menuId;
                continue;
            }

            if (isset($cart[$menuId]['added_price'])) {
                $addedPrice = (float) $cart[$menuId]['added_price'];
                $currentPrice = (float) $menu->price;
                if (abs($addedPrice - $currentPrice) > 0.001) {
                    $priceChanges[$menu->id] = [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'old_price' => $addedPrice,
                        'new_price' => $currentPrice,
                    ];
                }
            }

            $isAvailable =
                $menu->availability_status === 'Tersedia'
                && $menu->category !== null
                && $menu->category->status === 'Aktif'
                && $quantity > 0
                && $menu->stock >= $quantity;

            if ($isAvailable) {
                $subtotal += ((float) $menu->price + $addonPrice) * $quantity;
                $cartCount += $quantity;
            } else {
                $unavailableMenuIds[] = $menu->id;
            }
        }

        $subtotal = round($subtotal, 2);
        $tax = round($subtotal * 0.10, 2);
        $total = round($subtotal + $tax, 2);

        return compact(
            'cart',
            'menus',
            'subtotal',
            'tax',
            'total',
            'unavailableMenuIds',
            'priceChanges',
            'cartCount'
        );
    }

    /**
     * Menampilkan keranjang pelanggan (Gambar 5.7, F06, F14).
     */
    public function index(string $qr_code)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $summary = $this->buildCartSummary($qr_code);

        $recResult = AiRecommendationService::getCompanionRecommendations(
            array_keys($summary['cart']),
            6
        );

        return view('customer.cart.index', array_merge($summary, [
            'table' => $table,
            'recommendedMenus' => $recResult['menus'],
            'recommendationNote' => $recResult['note'],
        ]));
    }

    /**
     * Menambahkan menu ke keranjang.
     */
    public function store(Request $request, string $qr_code)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'QR Code meja tidak valid.'], 404);
            }
            return $this->invalidQrResponse($qr_code);
        }

        $validated = $request->validate([
            'menu_id' => 'required|integer|exists:menus,id',
            'quantity' => 'required|integer|min:1|max:100',
            'variant' => 'nullable|string|max:100',
            'addons' => 'nullable|array',
            'addons.*' => 'string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $menu = Menu::with('category')
            ->where('availability_status', 'Tersedia')
            ->where('stock', '>', 0)
            ->whereHas('category', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->findOrFail($validated['menu_id']);

        $cartKey = $this->cartKey($qr_code);
        $cart = session()->get($cartKey, []);

        $currentQuantity = (int) ($cart[$menu->id]['quantity'] ?? 0);
        $newQuantity = $currentQuantity + $validated['quantity'];

        if ($newQuantity > $menu->stock) {
            $msg = 'Jumlah pesanan melebihi stok menu yang tersedia.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $selectedAddons = [];
        $addonPrice = 0;
        $allowedAddonPrices = array_merge(self::ADDON_PRICES, $menu->addonPriceMap());

        if (!empty($validated['addons'])) {
            foreach ($validated['addons'] as $addonName) {
                if (array_key_exists($addonName, $allowedAddonPrices)) {
                    $selectedAddons[] = $addonName;
                    $addonPrice += (int) $allowedAddonPrices[$addonName];
                }
            }
        } elseif (isset($cart[$menu->id]['addons'])) {
            $selectedAddons = $cart[$menu->id]['addons'];
            $addonPrice = (float) ($cart[$menu->id]['addon_price'] ?? 0);
        }

        $variant = $request->filled('variant')
            ? $validated['variant']
            : ($cart[$menu->id]['variant'] ?? '');

        $cart[$menu->id] = [
            'quantity' => $newQuantity,
            'variant' => $variant,
            'addons' => $selectedAddons,
            'addon_price' => $addonPrice,
            'note' => $request->filled('note')
                ? $validated['note']
                : ($cart[$menu->id]['note'] ?? ''),
            'added_price' => (float) $menu->price,
        ];

        session()->put($cartKey, $cart);

        ActivityNotificationService::log(
            actorRole: 'Customer',
            actorName: 'Pelanggan (' . $table->table_number . ')',
            category: 'keranjang',
            action: 'create',
            title: 'Item Ditambahkan ke Keranjang',
            message: "Pelanggan {$table->table_number} menambahkan {$validated['quantity']}x {$menu->name} ke keranjang.",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu->id,
            metadata: [
                'table_number' => $table->table_number,
                'qr_code' => $table->qr_code,
                'menu_name' => $menu->name,
                'quantity' => (int) $validated['quantity'],
            ]
        );

        $cartCount = (int) collect($cart)->sum('quantity');

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => "{$menu->name} berhasil ditambahkan ke keranjang.",
                'cart_count' => $cartCount,
            ]);
        }

        if ($request->boolean('stay')) {
            return back()->with('success', "{$menu->name} berhasil ditambahkan ke keranjang.");
        }

        return redirect()
            ->route('customer.cart.index', ['qr_code' => $qr_code])
            ->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    /**
     * Mengubah jumlah dan catatan menu di keranjang.
     */
    public function update(Request $request, string $qr_code, int $menu)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $cartKey = $this->cartKey($qr_code);
        $cart = session()->get($cartKey, []);

        if (!isset($cart[$menu])) {
            return back()->with('error', 'Menu tidak ditemukan di keranjang.');
        }

        $menuData = Menu::where('availability_status', 'Tersedia')
            ->whereHas('category', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->findOrFail($menu);

        if ($validated['quantity'] > $menuData->stock) {
            return back()->with('error', 'Jumlah pesanan melebihi stok yang tersedia.');
        }

        $existing = $cart[$menu];
        $noteValue = $request->has('note')
            ? ($validated['note'] ?? '')
            : ($existing['note'] ?? '');

        $cart[$menu] = [
            'quantity' => $validated['quantity'],
            'variant' => $existing['variant'] ?? '',
            'addons' => $existing['addons'] ?? [],
            'addon_price' => (float) ($existing['addon_price'] ?? 0),
            'note' => $noteValue,
            'added_price' => $existing['added_price'] ?? (float) $menuData->price,
        ];

        session()->put($cartKey, $cart);

        ActivityNotificationService::log(
            actorRole: 'Customer',
            actorName: 'Pelanggan (' . $table->table_number . ')',
            category: 'keranjang',
            action: 'update',
            title: 'Keranjang Diperbarui',
            message: "Pelanggan {$table->table_number} memperbarui item {$menuData->name} (jumlah: {$validated['quantity']}).",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menuData->id,
            metadata: [
                'table_number' => $table->table_number,
                'qr_code' => $table->qr_code,
                'menu_name' => $menuData->name,
                'quantity' => (int) $validated['quantity'],
            ]
        );

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    /**
     * Menghapus menu dari keranjang.
     */
    public function destroy(string $qr_code, int $menu)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $cartKey = $this->cartKey($qr_code);
        $cart = session()->get($cartKey, []);

        $menuName = Menu::find($menu)?->name ?? ('Menu #' . $menu);

        unset($cart[$menu]);
        session()->put($cartKey, $cart);

        ActivityNotificationService::log(
            actorRole: 'Customer',
            actorName: 'Pelanggan (' . $table->table_number . ')',
            category: 'keranjang',
            action: 'delete',
            title: 'Item Dihapus dari Keranjang',
            message: "Pelanggan {$table->table_number} menghapus {$menuName} dari keranjang.",
            targetRole: 'All',
            referenceType: 'menu',
            referenceId: $menu,
            metadata: [
                'table_number' => $table->table_number,
                'qr_code' => $table->qr_code,
                'menu_name' => $menuName,
            ]
        );

        return back()->with('success', 'Menu berhasil dihapus dari keranjang.');
    }

    /**
     * Halaman Konfirmasi Pesanan sebelum dikirim (Gambar 5.8, F07).
     */
    public function confirm(string $qr_code)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $summary = $this->buildCartSummary($qr_code);

        if (empty($summary['cart'])) {
            return redirect()
                ->route('customer.cart.index', ['qr_code' => $qr_code])
                ->with('error', 'Keranjang masih kosong.');
        }

        $customerName = (string) session()->get($this->customerNameKey($qr_code), '');

        return view('customer.cart.confirm', array_merge($summary, [
            'table' => $table,
            'customerName' => $customerName,
        ]));
    }

    /**
     * Memproses checkout dan menyimpan pesanan.
     */
    public function checkout(Request $request, string $qr_code)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $request->validate([
            'payment_method' => 'nullable|in:Tunai,QRIS',
            'customer_name' => 'nullable|string|max:100',
        ]);

        if ($request->has('customer_name')) {
            $rawName = trim((string) $request->input('customer_name', ''));
            if ($rawName !== '') {
                session()->put($this->customerNameKey($qr_code), $rawName);
            } else {
                session()->forget($this->customerNameKey($qr_code));
            }
            $customerName = $rawName !== '' ? $rawName : null;
        } else {
            $sessionName = trim((string) session()->get($this->customerNameKey($qr_code), ''));
            $customerName = $sessionName !== '' ? $sessionName : null;
        }

        $paymentMethod = $request->input('payment_method', 'Tunai');
        $isInstantPayment = in_array($paymentMethod, ['QRIS', 'Transfer'], true);

        $cartKey = $this->cartKey($qr_code);
        $cart = session()->get($cartKey, []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $lowStockMenus = [];

        $order = DB::transaction(function () use ($cart, $table, $paymentMethod, $isInstantPayment, $customerName, &$lowStockMenus) {
            $orderItems = [];
            $subtotalAmount = 0;

            foreach ($cart as $menuId => $cartItem) {
                $menu = Menu::with('category')
                    ->whereHas('category', function ($query) {
                        $query->where('status', 'Aktif');
                    })
                    ->where('availability_status', 'Tersedia')
                    ->lockForUpdate()
                    ->find($menuId);

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada menu yang sudah tidak tersedia. Silakan periksa keranjang.',
                    ]);
                }

                $quantity = (int) ($cartItem['quantity'] ?? 0);

                if ($quantity < 1 || $quantity > $menu->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok menu ' . $menu->name . ' tidak mencukupi.',
                    ]);
                }

                $addonPrice = (float) ($cartItem['addon_price'] ?? 0);
                $unitPrice = round((float) $menu->price + $addonPrice, 2);
                $itemSubtotal = round($unitPrice * $quantity, 2);

                $noteParts = [];
                if (!empty($cartItem['variant'])) {
                    $noteParts[] = 'Varian: ' . $cartItem['variant'];
                }
                if (!empty($cartItem['addons']) && is_array($cartItem['addons'])) {
                    $noteParts[] = 'Tambahan: ' . implode(', ', $cartItem['addons']);
                }
                if (!empty($cartItem['note'])) {
                    $noteParts[] = 'Catatan: ' . $cartItem['note'];
                }

                $orderItems[] = [
                    'menu' => $menu,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'note' => !empty($noteParts) ? implode(' | ', $noteParts) : null,
                    'subtotal' => $itemSubtotal,
                ];

                $subtotalAmount += $itemSubtotal;
            }

            $subtotalAmount = round($subtotalAmount, 2);
            $taxAmount = round($subtotalAmount * 0.10, 2);
            $totalAmount = round($subtotalAmount + $taxAmount, 2);

            $orderData = [
                'order_number' => 'KK-'
                    . now()->format('YmdHis')
                    . '-'
                    . Str::upper(Str::random(4)),
                'dining_table_id' => $table->id,
                'session_id' => session()->getId(),
                'ordered_at' => now(),
                'subtotal_amount' => $subtotalAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'order_status' => 'Menunggu',
                'payment_method' => $paymentMethod,
            ];

            if (Schema::hasColumn('orders', 'customer_name')) {
                $orderData['customer_name'] = $customerName;
            }

            $order = Order::create($orderData);

            foreach ($orderItems as $item) {
                $order->items()->create([
                    'menu_id' => $item['menu']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'note' => $item['note'],
                    'subtotal' => $item['subtotal'],
                ]);

                $remainingStock = (int) $item['menu']->stock - $item['quantity'];

                $item['menu']->decrement('stock', $item['quantity']);

                if ($remainingStock <= 0) {
                    $item['menu']->update([
                        'availability_status' => 'Habis',
                    ]);
                }

                if ($remainingStock <= 100) {
                    $lowStockMenus[] = [
                        'id' => $item['menu']->id,
                        'name' => $item['menu']->name,
                        'remaining' => max(0, $remainingStock),
                    ];
                }
            }

            $now = now();
            DB::table('order_status_histories')->insert([
                'order_id' => $order->id,
                'status' => 'Menunggu',
                'changed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($isInstantPayment) {
                $tx = Transaction::create([
                    'order_id' => $order->id,
                    'transaction_at' => $now,
                    'amount' => $order->total_amount,
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'Menunggu',
                ]);

                $order->setRelation('transaction', $tx);
            }

            return $order;
        });

        session()->forget($cartKey);

        // Simpan nomor pesanan di sesi browser pelanggan (F11 tanpa akun permanen)
        $recentKey = $this->recentOrdersKey($qr_code);
        $recentOrders = session()->get($recentKey, []);
        array_unshift($recentOrders, $order->order_number);
        session()->put($recentKey, array_values(array_unique(array_slice($recentOrders, 0, 10))));

        $actorLabel = $customerName
            ? "{$customerName} ({$table->table_number})"
            : "Pelanggan ({$table->table_number})";
        $orderNotifMessage = $customerName
            ? "Pelanggan {$customerName} ({$table->table_number}) membuat pesanan {$order->order_number} senilai "
                . ActivityNotificationService::formatRupiah($order->total_amount) . '.'
            : "Pelanggan {$table->table_number} membuat pesanan {$order->order_number} senilai "
                . ActivityNotificationService::formatRupiah($order->total_amount) . '.';

        ActivityNotificationService::log(
            actorRole: 'Customer',
            actorName: $actorLabel,
            category: 'pesanan',
            action: 'checkout',
            title: 'Pesanan Baru Masuk',
            message: $orderNotifMessage,
            targetRole: 'All',
            referenceType: 'order',
            referenceId: $order->id,
            metadata: [
                'order_number' => $order->order_number,
                'customer_name' => $customerName,
                'table_number' => $table->table_number,
                'qr_code' => $table->qr_code,
                'total_amount' => (float) $order->total_amount,
                'payment_method' => $paymentMethod,
            ]
        );

        foreach ($lowStockMenus as $lowStock) {
            $isOut = $lowStock['remaining'] <= 0;
            ActivityNotificationService::log(
                actorRole: 'Sistem',
                actorName: 'Sistem Stok',
                category: 'stok_menipis',
                action: 'low_stock',
                title: $isOut ? 'Stok Menu Habis' : 'Stok Menu Menipis',
                message: $isOut
                    ? "Stok menu {$lowStock['name']} habis setelah pesanan {$order->order_number}."
                    : "Stok menu {$lowStock['name']} menipis (tersisa {$lowStock['remaining']}).",
                targetRole: 'All',
                referenceType: 'menu',
                referenceId: $lowStock['id'],
                metadata: [
                    'menu_id' => $lowStock['id'],
                    'stock' => $lowStock['remaining'],
                ]
            );
        }

        return redirect()->route('customer.order.success', [
            'qr_code' => $qr_code,
            'order_number' => $order->order_number,
        ]);
    }

    /**
     * Menampilkan halaman Status Pesanan & Estimasi Waktu Tunggu (Gambar 5.9, F11, F15).
     */
    public function success(string $qr_code, string $order_number)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $order = Order::with(['items.menu', 'transaction'])
            ->where('order_number', $order_number)
            ->where('dining_table_id', $table->id)
            ->firstOrFail();

        $historyRows = $order->statusHistoryRows();
        $stepTimes = [];
        foreach ($historyRows as $row) {
            $stepTimes[$row->status] = \Carbon\Carbon::parse($row->changed_at)->format('H:i');
        }

        $waitEstimate = AiWaitTimeService::estimateForOrder($order);

        $subtotal = $order->subtotal_amount !== null
            ? (float) $order->subtotal_amount
            : (float) $order->items->sum('subtotal');
        $tax = $order->tax_amount !== null
            ? (float) $order->tax_amount
            : max(0, round((float) $order->total_amount - $subtotal, 2));

        $paymentBarcode = in_array($order->payment_method, ['QRIS', 'Transfer'], true)
            ? PaymentBarcodeService::generate(
                $order->payment_method,
                $order->order_number,
                $table->table_number,
                (float) $order->total_amount
            )
            : null;

        $cartCount = (int) collect(session()->get($this->cartKey($qr_code), []))->sum('quantity');

        return view('customer.order.success', compact(
            'table',
            'order',
            'stepTimes',
            'waitEstimate',
            'subtotal',
            'tax',
            'cartCount',
            'paymentBarcode'
        ));
    }

    /**
     * Konfirmasi otomatis pembayaran digital (QRIS / Transfer) setelah pesanan dibuat.
     */
    public function confirmDigitalPayment(Request $request, string $qr_code, string $order_number)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $order = Order::with('transaction')
            ->where('order_number', $order_number)
            ->where('dining_table_id', $table->id)
            ->firstOrFail();

        if (!in_array($order->payment_method, ['QRIS', 'Transfer'], true)) {
            return back()->with('error', 'Pembayaran tunai diproses oleh kasir.');
        }

        if ($order->transaction && strtolower($order->transaction->payment_status ?? '') === 'berhasil') {
            return redirect()
                ->route('customer.order.success', [
                    'qr_code' => $qr_code,
                    'order_number' => $order->order_number,
                ])
                ->with('success', 'Pembayaran pesanan ini sudah Lunas.');
        }

        $transaction = DB::transaction(function () use ($order) {
            $now = now();

            $tx = Transaction::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'transaction_at' => $now,
                    'amount' => $order->total_amount,
                    'payment_method' => $order->payment_method,
                    'payment_status' => 'Berhasil',
                ]
            );

            if ($order->order_status === 'Menunggu') {
                $order->update(['order_status' => 'Diproses']);

                DB::table('order_status_histories')->insert([
                    'order_id' => $order->id,
                    'status' => 'Diproses',
                    'changed_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return $tx;
        });

        $payerLabel = $order->customer_name
            ? "{$order->customer_name} ({$table->table_number})"
            : "Pelanggan ({$table->table_number})";
        $payerSuffix = $order->customer_name ? " atas nama {$order->customer_name}" : '';

        ActivityNotificationService::log(
            actorRole: 'Customer',
            actorName: $payerLabel,
            category: 'transaksi',
            action: 'payment_success',
            title: 'Transaksi Pembayaran Berhasil',
            message: "Pembayaran {$order->payment_method} untuk pesanan {$order->order_number}{$payerSuffix} sebesar "
                . ActivityNotificationService::formatRupiah($order->total_amount)
                . " terkonfirmasi otomatis (Lunas).",
            targetRole: 'All',
            referenceType: 'transaction',
            referenceId: $transaction->id,
            metadata: [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'table_number' => $table->table_number,
                'qr_code' => $table->qr_code,
                'payment_method' => $order->payment_method,
                'payment_status' => 'Berhasil',
                'amount' => (float) $order->total_amount,
                'auto_confirmed' => true,
            ]
        );

        return redirect()
            ->route('customer.order.success', [
                'qr_code' => $qr_code,
                'order_number' => $order->order_number,
            ])
            ->with('success', 'Pembayaran berhasil dikonfirmasi otomatis! Status pesanan kini Lunas.');
    }

    /**
     * Endpoint JSON live polling status pesanan 4-tahap & AI estimasi waktu (F11, F15).
     */
    public function statusJson(string $qr_code, string $order_number)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return response()->json(['ok' => false], 404);
        }

        $order = Order::with('transaction')
            ->where('order_number', $order_number)
            ->where('dining_table_id', $table->id)
            ->first();

        if (!$order) {
            return response()->json(['ok' => false], 404);
        }

        $historyRows = $order->statusHistoryRows();
        $stepTimes = [];
        foreach ($historyRows as $row) {
            $stepTimes[$row->status] = \Carbon\Carbon::parse($row->changed_at)->format('H:i');
        }

        $stepIndex = match ($order->order_status) {
            'Menunggu' => 0,
            'Diproses' => 1,
            'Siap Saji' => 2,
            'Selesai' => 3,
            default => -1,
        };

        $waitEstimate = AiWaitTimeService::estimateForOrder($order);
        $isDigital = in_array($order->payment_method, ['QRIS', 'Transfer'], true);
        $rawPayStatus = $order->transaction?->payment_status;
        $isPaid = strtolower($rawPayStatus ?? '') === 'berhasil';

        if ($isDigital) {
            $displayPayStatus = $isPaid ? 'Lunas' : 'Menunggu';
            $rawPayStatus = $isPaid ? 'Berhasil' : 'Menunggu';
        } else {
            $displayPayStatus = $isPaid ? 'Lunas' : ($rawPayStatus ?? 'Menunggu Pembayaran');
        }

        return response()->json([
            'ok' => true,
            'order_status' => $order->order_status,
            'payment_status' => $displayPayStatus,
            'payment_status_raw' => $rawPayStatus ?? 'Menunggu',
            'step_index' => $stepIndex,
            'step_times' => $stepTimes,
            'wait_estimate' => $waitEstimate,
        ]);
    }

    /**
     * Pelacakan pesanan pelanggan tanpa akun berdasarkan sesi & nomor pesanan (F11).
     */
    public function trackOrders(Request $request, string $qr_code)
    {
        $table = $this->findTable($qr_code);
        if (!$table) {
            return $this->invalidQrResponse($qr_code);
        }

        $searchError = null;
        if ($request->filled('order_number')) {
            $orderNumber = trim($request->order_number);
            $found = Order::where('order_number', $orderNumber)
                ->where('dining_table_id', $table->id)
                ->first();

            if ($found) {
                return redirect()->route('customer.order.success', [
                    'qr_code' => $qr_code,
                    'order_number' => $found->order_number,
                ]);
            }

            $searchError = "Pesanan dengan nomor \"{$orderNumber}\" tidak ditemukan untuk {$table->table_number}.";
        }

        $recentNumbers = session()->get($this->recentOrdersKey($qr_code), []);
        $sessionId = session()->getId();

        $orders = Order::with('transaction')
            ->where('dining_table_id', $table->id)
            ->where(function ($q) use ($sessionId, $recentNumbers) {
                $q->where('session_id', $sessionId);
                if (!empty($recentNumbers)) {
                    $q->orWhereIn('order_number', $recentNumbers);
                }
            })
            ->latest('ordered_at')
            ->limit(10)
            ->get();

        $cartCount = (int) collect(session()->get($this->cartKey($qr_code), []))->sum('quantity');

        return view('customer.order.track', compact(
            'table',
            'orders',
            'cartCount',
            'searchError'
        ));
    }
}
