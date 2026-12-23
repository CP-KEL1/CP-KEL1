<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - KEDAI KARO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #9B8989;
            color: #401B01;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 228px;
            min-width: 228px;
            background: #FFFFFF;
            padding: 22px 16px;
            flex-shrink: 0;
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.06);
        }

        .logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo img {
            width: 112px;
            height: 112px;
            object-fit: contain;
        }

        .brand-script {
            font-family: Georgia, 'Times New Roman', serif;
            font-style: italic;
            font-size: 20px;
            color: #401B01;
            margin-top: -2px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 12px;
            color: #8B7771;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 9px;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
            text-align: left;
        }

        .menu-item.active {
            background: #FFF1EE;
            color: #F03737;
            font-weight: 700;
        }

        .menu-icon {
            width: 28px;
            text-align: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .menu-divider {
            border: none;
            border-top: 1px solid #EAE1DC;
            margin: 14px 4px;
        }

        .logout {
            color: #F03737;
            font-weight: 700;
        }

        /* MAIN */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 20px 24px 32px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .header h1 {
            font-size: 23px;
            font-weight: 800;
            color: #2E1404;
            margin-bottom: 3px;
        }

        .header p {
            font-size: 12px;
            color: #F6EFEF;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-meta {
            text-align: right;
            font-size: 11px;
            line-height: 1.45;
            color: #2E1404;
        }

        .header-meta small {
            display: block;
            color: #F7F0F0;
            font-size: 10.5px;
        }

        .profile {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #401B01;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        /* RECEIPT CARD (THERMAL SLIP STYLE) */
        .receipt-card {
            max-width: 360px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 8px;
            padding: 24px 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.16);
            font-family: 'Courier New', Courier, monospace;
            font-size: 12.5px;
            color: #222222;
            line-height: 1.45;
        }

        .receipt-card[data-paper-size="58mm"] {
            max-width: 260px;
            padding: 18px 14px;
            font-size: 11.5px;
        }

        .receipt-card[data-paper-size="A4"] {
            max-width: 680px;
            padding: 28px 30px;
            font-family: Arial, sans-serif;
            font-size: 13.5px;
        }

        .tp-center {
            text-align: center;
        }

        .tp-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-bottom: 6px;
        }

        .tp-title {
            font-size: 16px;
            font-weight: 800;
            color: #111111;
            margin-bottom: 3px;
            font-family: Arial, sans-serif;
        }

        .tp-subtext {
            font-size: 11px;
            color: #555555;
            line-height: 1.4;
            font-family: Arial, sans-serif;
        }

        .tp-hr {
            border: none;
            border-top: 1px dashed #B5B5B5;
            margin: 12px 0;
        }

        .tp-meta {
            font-size: 12px;
            color: #222222;
            line-height: 1.55;
        }

        .tp-meta div {
            word-break: break-word;
        }

        .tp-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin: 4px 0;
            font-variant-numeric: tabular-nums;
        }

        .tp-row .tp-right {
            white-space: nowrap;
            text-align: right;
        }

        .tp-item {
            margin: 7px 0;
        }

        .tp-item-detail {
            font-size: 10.5px;
            color: #666666;
            padding-left: 14px;
            margin-top: 1px;
            line-height: 1.35;
        }

        .tp-total {
            font-size: 14.5px;
            font-weight: 800;
            color: #111111;
            margin: 6px 0;
        }

        .tp-footer {
            text-align: center;
            font-size: 11.5px;
            color: #333333;
            font-family: Arial, sans-serif;
            line-height: 1.45;
        }

        .tp-ref {
            font-size: 10px;
            color: #777777;
            margin-top: 6px;
            font-family: 'Courier New', Courier, monospace;
        }

        .tp-kitchen-item {
            margin: 8px 0;
        }

        .tp-kitchen-line {
            font-size: 13px;
            font-weight: 700;
            color: #111111;
        }

        .tp-kitchen-note {
            font-size: 11px;
            color: #333333;
            padding-left: 16px;
            margin-top: 2px;
            line-height: 1.35;
        }

        .receipt-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #EFE7E4;
            margin-bottom: 16px;
        }

        .receipt-top h2 {
            font-size: 20px;
            font-weight: 800;
            color: #2E1404;
            margin-bottom: 4px;
        }

        .receipt-meta {
            font-size: 12px;
            color: #8B7771;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #E0F9D9;
            color: #39744D;
        }

        .receipt-brand {
            text-align: center;
            margin-bottom: 18px;
        }

        .receipt-brand h3 {
            font-size: 19px;
            font-weight: 800;
            color: #2E1404;
            margin-bottom: 4px;
        }

        .receipt-brand p {
            font-size: 11.5px;
            color: #7B665D;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .receipt-table th {
            background: #FAF7F6;
            color: #8B7771;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #EFE7E4;
        }

        .receipt-table th.ctr,
        .receipt-table td.ctr {
            text-align: center;
        }

        .receipt-table th.num,
        .receipt-table td.num {
            text-align: right;
        }

        .receipt-table td {
            padding: 12px;
            border-bottom: 1px solid #F2ECE9;
            font-size: 13px;
            color: #401B01;
        }

        .item-note {
            font-size: 11px;
            color: #9A877F;
            margin-top: 2px;
        }

        .summary-rows {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #6B564D;
        }

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F7F2EF;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 18px;
        }

        .total-box-label {
            font-size: 14px;
            font-weight: 700;
            color: #2E1404;
        }

        .total-box-value {
            font-size: 22px;
            font-weight: 800;
            color: #2E1404;
        }

        .payment-row {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 14px;
            padding-top: 14px;
            border-top: 1px solid #EFE7E4;
            margin-bottom: 22px;
        }

        .pay-box-label {
            font-size: 11.5px;
            font-weight: 600;
            color: #7B665D;
            margin-bottom: 6px;
        }

        .pay-box {
            height: 44px;
            border-radius: 9px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            font-size: 15px;
            font-weight: 800;
            border: 1.2px solid #E5DBD7;
            color: #2E1404;
            background: #FFFFFF;
        }

        .pay-box.change {
            border: none;
            background: #E7F5EC;
            color: #1F7A43;
        }

        .receipt-footer {
            text-align: center;
            color: #401B01;
            margin-top: 10px;
        }

        .receipt-footer strong {
            display: block;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .receipt-footer .ref-label {
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .receipt-footer .ref-code {
            font-size: 11.5px;
            color: #7B665D;
        }

        .action-bar {
            max-width: 520px;
            margin: 16px auto 0;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 11px 18px;
            border-radius: 9px;
            background: #FFFFFF;
            color: #401B01;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 11px 22px;
            border-radius: 9px;
            border: none;
            background: #F03737;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #D92B2B;
        }

        .receipt-switcher {
            max-width: 520px;
            margin: 0 auto 14px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .switcher-tab {
            flex: 1;
            min-width: 210px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 16px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.85);
            color: #401B01;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            border: 2px solid transparent;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .switcher-tab:hover {
            background: #FFFFFF;
        }

        .switcher-tab.active {
            background: #452006;
            color: #FFFFFF;
            border-color: #452006;
        }

        .switcher-tab.active.is-kitchen {
            background: #B45309;
            border-color: #B45309;
            color: #FFFFFF;
        }

        .switcher-tab.is-disabled {
            background: rgba(255, 255, 255, 0.55);
            color: #7D6A62;
            cursor: not-allowed;
        }

        .receipt-type-banner {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.4px;
            margin-bottom: 12px;
        }

        .receipt-type-banner.is-customer {
            background: #F4ECE7;
            color: #452006;
            border: 1px solid #E3D3C8;
        }

        .receipt-type-banner.is-kitchen {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FCD34D;
        }

        .kitchen-status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #EDE4E0;
            color: #401B01;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kitchen-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .kitchen-table th {
            text-align: left;
            padding: 11px 10px;
            background: #FAF3EE;
            color: #401B01;
            font-size: 12.5px;
            font-weight: 800;
            border-bottom: 2px solid #E7D9CF;
        }

        .kitchen-table td {
            padding: 14px 10px;
            border-bottom: 1px dashed #DFD2C8;
            vertical-align: top;
        }

        .kitchen-qty-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            padding: 7px 10px;
            border-radius: 8px;
            background: #452006;
            color: #FFFFFF;
            font-size: 17px;
            font-weight: 800;
        }

        .kitchen-menu-name {
            font-size: 16px;
            font-weight: 800;
            color: #2E1404;
            margin-bottom: 4px;
        }

        .kitchen-note-box {
            display: inline-block;
            margin-top: 4px;
            padding: 6px 10px;
            border-radius: 6px;
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            color: #92400E;
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.4;
        }

        .kitchen-summary-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 10px;
            background: #FAF3EE;
            border: 1px solid #E6D5C8;
            font-size: 14px;
            font-weight: 800;
            color: #401B01;
            margin-bottom: 18px;
        }

        .btn-bt:hover {
            background: #1A4587;
        }

        @media print {
            body {
                background: #FFFFFF;
            }
            .sidebar,
            .header,
            .receipt-switcher,
            .action-bar,
            .kk-toast-stack {
                display: none !important;
            }
            .main-content {
                padding: 0;
            }
            .receipt-card {
                box-shadow: none;
                border: none;
                border-radius: 0;
                margin: 0 auto;
                width: 80mm;
                max-width: 80mm;
                padding: 4mm 2mm;
            }
            .receipt-card[data-paper-size="58mm"] {
                width: 58mm;
                max-width: 58mm;
                padding: 3mm 1.5mm;
                font-size: 10.5px;
            }
            .receipt-card[data-paper-size="A4"] {
                width: 100%;
                max-width: 100%;
                padding: 12mm;
                border: 1px solid #E5DBD7;
            }
        }

        @media (max-width: 720px) {
            .dashboard {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 12px;
            }
            .payment-row {
                grid-template-columns: 1fr;
            }
            .receipt-card {
                padding: 20px 16px;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>
<body>

@php
    $kasirName = auth('kasir')->user()?->name ?? auth()->user()?->name ?? 'Kasir';
    $order = $order ?? $transaction?->order;
    $receiptType = ($receiptType ?? 'pelanggan') === 'dapur' ? 'dapur' : 'pelanggan';
    $isKitchen = $receiptType === 'dapur';
    $rawTable = $order?->diningTable?->table_number ?? 'Tanpa Meja';
    $tableLabel = str_starts_with(strtolower($rawTable), 'meja') ? $rawTable : 'Meja ' . $rawTable;
    $totalQty = $order ? (int) $order->items->sum('quantity') : 0;
    $menuCount = $order ? $order->items->count() : 0;
    $subtotalVal = $order
        ? (float) ($order->subtotal_amount > 0 ? $order->subtotal_amount : $order->items->sum('subtotal'))
        : (float) ($transaction?->amount ?? 0);
    $taxVal = $order
        ? (float) ($order->tax_amount ?? max(0, (float) ($transaction?->amount ?? $order->total_amount) - $subtotalVal))
        : 0;
    $totalVal = (float) ($transaction?->amount ?? $order?->total_amount ?? 0);
    $storeName = ($kasirSettings->receipt_header_title ?? null) ?: ($restaurantSetting?->restaurant_name ?? 'Kedai Karo New');
    $storeAddress = ($kasirSettings->receipt_header_address ?? null) ?: ($restaurantSetting?->address ?? 'Jl. Raya Kledokan No. 23, Caturtunggal, Depok, Sleman, DIY');
    $storePhone = $kasirSettings->receipt_header_phone ?? null;
    $footerText = ($kasirSettings->receipt_footer_text ?? null) ?: 'Terima kasih atas pembelian Anda!';
    $paperSize = in_array($kasirSettings->paper_size ?? '80mm', ['58mm', '80mm', 'A4'], true)
        ? ($kasirSettings->paper_size ?? '80mm')
        : '80mm';
    $showLogo = (bool) ($kasirSettings->show_logo_on_receipt ?? true);
    $showCashierName = (bool) ($kasirSettings->show_cashier_name ?? true);
    $showCustomerName = (bool) ($kasirSettings->show_customer_name ?? true);
    $showKitchenNotes = (bool) ($kasirSettings->show_kitchen_notes ?? true);
    $autoPrint = (bool) ($kasirSettings->auto_print_receipt ?? false);
    $printerConnection = $kasirSettings->printer_connection ?? 'browser';
    $escposWidth = (int) ($kasirSettings->escpos_char_width ?? 32);
    $autoCut = (bool) ($kasirSettings->auto_cut_paper ?? true);
    $openDrawer = (bool) ($kasirSettings->open_cash_drawer ?? false);
    $orderTimeText = $order?->ordered_at
        ? \Carbon\Carbon::parse($order->ordered_at)->format('d/m/Y H:i') . ' WIB'
        : ($transaction?->transaction_at ? $transaction->transaction_at->format('d/m/Y H:i') . ' WIB' : '-');
    $kitchenUrl = $transaction
        ? route('kasir.transactions.receipt', ['transaction' => $transaction->id, 'type' => 'dapur'])
        : ($order ? route('kasir.orders.kitchen-receipt', $order->id) : '#');
    $customerUrl = $transaction
        ? route('kasir.transactions.receipt', ['transaction' => $transaction->id, 'type' => 'pelanggan', 'paid_amount' => (int) $paidAmount])
        : null;
@endphp

<div class="dashboard">
    @include('partials.kasir-sidebar', ['active' => 'transactions'])

    <main class="main-content">
        @include('partials.panel-header', [
            'title' => $isKitchen ? 'Struk Dapur' : 'Struk Pelanggan',
            'subtitle' => 'Selamat datang, ' . $kasirName . '! ' . ($isKitchen ? 'Tiket pesanan dapur tanpa nominal harga.' : 'Bukti pembayaran lengkap dengan nominal harga.'),
            'role' => 'kasir',
            'userName' => $kasirName,
            'headerClass' => 'no-print',
        ])

        <div class="kk-page-surface">
        <div class="receipt-switcher">
            @if($customerUrl)
                <a href="{{ $customerUrl }}" class="switcher-tab {{ !$isKitchen ? 'active' : '' }}">
                    🧾 Struk Pelanggan (Dengan Harga)
                </a>
            @else
                <span class="switcher-tab is-disabled" title="Tersedia setelah pembayaran tercatat">
                    🧾 Struk Pelanggan (Belum Dibayar)
                </span>
            @endif

            <a href="{{ $kitchenUrl }}" class="switcher-tab {{ $isKitchen ? 'active is-kitchen' : '' }}">
                🍳 Struk Dapur (Tanpa Harga)
            </a>
        </div>

        <article class="receipt-card" data-paper-size="{{ $paperSize }}">
            @if($isKitchen)
                <div class="tp-center">
                    @if($showLogo)
                        <img src="{{ asset('images/logo kedai karo.png') }}" alt="Logo" class="tp-logo">
                    @endif
                    <div class="tp-title">{{ $storeName }}</div>
                </div>

                <hr class="tp-hr">

                <div class="tp-meta">
                    <div>No: {{ $order?->order_number ?? '-' }}</div>
                    <div style="font-weight:800;">Meja: {{ $tableLabel }}</div>
                    @if($showCustomerName && !empty($order?->customer_name))
                        <div>Pelanggan: <strong>{{ $order->customer_name }}</strong></div>
                    @endif
                    @if($showCashierName)
                        <div>Kasir: {{ $kasirName }}</div>
                    @endif
                    <div>Waktu: {{ $orderTimeText }}</div>
                    <div>Status: {{ $order?->order_status ?? 'Menunggu' }}</div>
                </div>

                <hr class="tp-hr">

                <div>
                    @if($order && $order->items->count() > 0)
                        @foreach($order->items as $item)
                            <div class="tp-kitchen-item">
                                <div class="tp-kitchen-line">{{ $item->quantity }}x {{ $item->menu?->name ?? 'Menu #' . $item->menu_id }}</div>
                                @if($showKitchenNotes && $item->note)
                                    <div class="tp-kitchen-note">-&gt; {{ $item->note }}</div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="tp-center" style="color:#666666;padding:8px 0;">Tidak ada rincian item.</div>
                    @endif
                </div>

                <hr class="tp-hr">

                <div class="tp-row tp-total" style="font-size:13px;">
                    <span>Total Pesanan Dapur</span>
                    <span class="tp-right">{{ $totalQty }} porsi ({{ $menuCount }} menu)</span>
                </div>

                <hr class="tp-hr">

                <div class="tp-footer">
                    Mohon siapkan pesanan sesuai urutan &amp; catatan pelanggan.
                </div>
            @else
                <div class="tp-center">
                    @if($showLogo)
                        <img src="{{ asset('images/logo kedai karo.png') }}" alt="Logo" class="tp-logo">
                    @endif
                    <div class="tp-title">{{ $storeName }}</div>
                    @if($storeAddress)
                        <div class="tp-subtext">{{ $storeAddress }}</div>
                    @endif
                    @if($storePhone)
                        <div class="tp-subtext">Telp: {{ $storePhone }}</div>
                    @endif
                </div>

                <hr class="tp-hr">

                <div class="tp-meta">
                    <div>No: {{ $order?->order_number ?? ('TX-' . $transaction->id) }}</div>
                    <div>Meja: {{ $tableLabel }}</div>
                    @if($showCustomerName && !empty($order?->customer_name))
                        <div>Pelanggan: <strong>{{ $order->customer_name }}</strong></div>
                    @endif
                    @if($showCashierName)
                        <div>Kasir: {{ $kasirName }}</div>
                    @endif
                    <div>Waktu: {{ $transaction->transaction_at ? $transaction->transaction_at->format('d/m/Y H:i') . ' WIB' : '-' }}</div>
                    <div>Bayar: {{ $transaction->payment_method }} ({{ $transaction->payment_status }})</div>
                </div>

                <hr class="tp-hr">

                <div>
                    @if($order && $order->items->count() > 0)
                        @foreach($order->items as $item)
                            <div class="tp-item">
                                <div class="tp-row">
                                    <span>{{ $item->quantity }}x {{ $item->menu?->name ?? 'Menu #' . $item->menu_id }}</span>
                                    <span class="tp-right">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="tp-item-detail">
                                    @ Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                                    @if($item->note)
                                        • {{ $item->note }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="tp-center" style="color:#8B7771;padding:10px 0;">Tidak ada rincian item.</div>
                    @endif
                </div>

                <hr class="tp-hr">

                <div class="tp-row">
                    <span>Subtotal ({{ $totalQty }} item)</span>
                    <span class="tp-right">Rp {{ number_format($subtotalVal, 0, ',', '.') }}</span>
                </div>
                <div class="tp-row">
                    <span>Pajak (10%)</span>
                    <span class="tp-right">Rp {{ number_format($taxVal, 0, ',', '.') }}</span>
                </div>

                <hr class="tp-hr">

                <div class="tp-row tp-total">
                    <span>TOTAL</span>
                    <span class="tp-right">Rp {{ number_format($totalVal, 0, ',', '.') }}</span>
                </div>
                <div class="tp-row">
                    <span>Nominal bayar</span>
                    <span class="tp-right">Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                </div>
                <div class="tp-row">
                    <span>Kembalian</span>
                    <span class="tp-right">Rp {{ number_format($changeAmount, 0, ',', '.') }}</span>
                </div>

                <hr class="tp-hr">

                <div class="tp-footer">
                    <div>{{ $footerText }}</div>
                    <div class="tp-ref">
                        Ref: {{ $order?->order_number ?? 'TRX-' . $transaction->id }} / TRX-{{ str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            @endif
        </article>

        <div class="action-bar">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('kasir.transactions.index', $order ? ['order_id' => $order->id] : []) }}" class="btn-back">
                    ← Kembali ke Transaksi
                </a>
                @if($isKitchen)
                    <a href="{{ route('kasir.orders.index') }}" class="btn-back">
                        🍽️ Daftar Pesanan
                    </a>
                @endif
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                @if($printerConnection === 'bluetooth')
                    <button type="button" class="btn-bt" id="btnPrintBluetooth">
                        📡 Cetak Bluetooth
                    </button>
                @endif
                <button type="button" class="btn-print" onclick="window.print()">
                    {{ $isKitchen ? '🖨️ Cetak Struk Dapur' : '🖨️ Cetak Struk Pelanggan' }}
                </button>
            </div>
        </div>
        </div>
    </main>
</div>

@php
    $btPayloadItems = [];
    if ($order && $order->items->count() > 0) {
        foreach ($order->items as $it) {
            $btPayloadItems[] = [
                'name' => (string) ($it->menu?->name ?? ('Menu #' . $it->menu_id)),
                'qty' => (int) $it->quantity,
                'note' => (string) ($it->note ?? ''),
                'subtotal' => (float) $it->subtotal,
            ];
        }
    }
    $btConfig = [
        'isKitchen' => $isKitchen,
        'width' => $escposWidth,
        'autoCut' => $autoCut,
        'openDrawer' => $openDrawer,
        'storeName' => $storeName,
        'storeAddress' => $storeAddress,
        'storePhone' => $storePhone ?? '',
        'tableLabel' => $tableLabel,
        'orderNumber' => $order?->order_number ?? '-',
        'customerName' => ($showCustomerName && !empty($order?->customer_name)) ? $order->customer_name : '',
        'cashierName' => $showCashierName ? $kasirName : '',
        'showKitchenNotes' => $showKitchenNotes,
        'subtotal' => $subtotalVal,
        'tax' => $taxVal,
        'total' => $totalVal,
        'paid' => $paidAmount,
        'change' => $changeAmount,
        'footerText' => $footerText,
        'items' => $btPayloadItems,
    ];
    $autoPrintJs = $autoPrint && $printerConnection !== 'bluetooth';
@endphp

<script>
    (function () {
        const autoPrint = @json($autoPrintJs);
        if (autoPrint) {
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 350);
            });
        }

        const btBtn = document.getElementById('btnPrintBluetooth');
        if (!btBtn) return;

        const cfg = @json($btConfig);

        function padLine(left, right, width) {
            const space = Math.max(1, width - left.length - right.length);
            return left + ' '.repeat(space) + right;
        }

        function rp(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function buildEscPosText() {
            const w = cfg.width || 32;
            const sep = '-'.repeat(w) + '\n';
            let t = '';
            t += cfg.storeName + '\n';
            if (cfg.isKitchen) {
                t += '*** STRUK DAPUR ***\n';
            } else {
                if (cfg.storeAddress) t += cfg.storeAddress + '\n';
                if (cfg.storePhone) t += 'Telp: ' + cfg.storePhone + '\n';
            }
            t += sep;
            t += 'Meja : ' + cfg.tableLabel + '\n';
            t += 'No   : ' + cfg.orderNumber + '\n';
            if (cfg.customerName) t += 'Nama : ' + cfg.customerName + '\n';
            if (cfg.cashierName) t += 'Kasir: ' + cfg.cashierName + '\n';
            t += sep;

            (cfg.items || []).forEach(function (it) {
                if (cfg.isKitchen) {
                    t += it.qty + 'x ' + it.name + '\n';
                    if (cfg.showKitchenNotes && it.note) {
                        t += '   -> ' + it.note + '\n';
                    }
                } else {
                    t += it.qty + 'x ' + it.name + '\n';
                    t += padLine('', rp(it.subtotal), w) + '\n';
                }
            });

            t += sep;
            if (!cfg.isKitchen) {
                t += padLine('Subtotal', rp(cfg.subtotal), w) + '\n';
                t += padLine('Pajak 10%', rp(cfg.tax), w) + '\n';
                t += padLine('TOTAL', rp(cfg.total), w) + '\n';
                t += padLine('Bayar', rp(cfg.paid), w) + '\n';
                t += padLine('Kembali', rp(cfg.change), w) + '\n';
                t += sep + cfg.footerText + '\n';
            } else {
                t += 'Siapkan sesuai urutan pesanan\n';
            }
            t += '\n\n\n';
            return t;
        }

        btBtn.addEventListener('click', async function () {
            if (!navigator.bluetooth) {
                if (window.kkToast) {
                    window.kkToast('⚠️', 'Bluetooth Tidak Didukung', 'Browser ini belum mendukung Web Bluetooth. Gunakan Chrome/Edge atau tombol Cetak Browser.', 'error');
                }
                return;
            }

            try {
                const device = await navigator.bluetooth.requestDevice({
                    acceptAllDevices: true,
                    optionalServices: ['000018f0-0000-1000-8000-00805f9b34fb']
                });
                const server = await device.gatt.connect();
                const service = await server.getPrimaryService('000018f0-0000-1000-8000-00805f9b34fb');
                const chars = await service.getCharacteristics();
                const writable = chars.find(c => c.properties.write || c.properties.writeWithoutResponse);
                if (!writable) throw new Error('Karakteristik tulis printer tidak ditemukan.');

                const enc = new TextEncoder();
                const textBytes = enc.encode(buildEscPosText());
                const init = [0x1B, 0x40];
                const drawer = cfg.openDrawer ? [0x1B, 0x70, 0x00, 0x19, 0xFA] : [];
                const cut = cfg.autoCut ? [0x1D, 0x56, 0x41, 0x10] : [];
                const payload = new Uint8Array([...init, ...textBytes, ...cut, ...drawer]);

                const chunkSize = 180;
                for (let i = 0; i < payload.length; i += chunkSize) {
                    await writable.writeValue(payload.slice(i, i + chunkSize));
                }

                if (window.kkToast) {
                    window.kkToast('✅', 'Berhasil Dicetak', 'Struk berhasil dikirim ke printer Bluetooth ' + (device.name || '') + '.', 'success');
                }
            } catch (err) {
                if (err && err.name === 'NotFoundError') return;
                if (window.kkToast) {
                    window.kkToast('⚠️', 'Gagal Cetak Bluetooth', (err && err.message) ? err.message : 'Pastikan printer menyala dan terhubung.', 'error');
                }
            }
        });
    })();
</script>

</body>
</html>
