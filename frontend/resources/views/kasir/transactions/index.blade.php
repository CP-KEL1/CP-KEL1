<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir Aktif - KEDAI KARO</title>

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

        /* ================= SIDEBAR ================= */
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
            transition: 0.18s ease;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
            text-align: left;
        }

        .menu-item:hover {
            background: #FAF3F0;
            color: #401B01;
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

        .logout:hover {
            background: #FFF1EE;
            color: #D12626;
        }

        /* ================= MAIN CONTENT ================= */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 20px 22px 28px;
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
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
        }

        .alert {
            padding: 11px 14px;
            border-radius: 9px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 500;
        }

        .alert-success {
            background: #E0F9D9;
            color: #216E3A;
            border: 1px solid #B7E4BE;
        }

        .alert-error {
            background: #FFF1EE;
            color: #C92A2A;
            border: 1px solid #F6C2C2;
        }

        /* ================= TWO COLUMN POS GRID ================= */
        .pos-grid {
            display: grid;
            grid-template-columns: 330px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .panel-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(45, 22, 10, 0.12);
        }

        /* ================= LEFT QUEUE PANEL ================= */
        .queue-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .queue-header h2 {
            font-size: 16px;
            font-weight: 800;
            color: #2E1404;
        }

        .queue-count-pill {
            font-size: 11px;
            font-weight: 600;
            color: #7B665D;
            background: #F4EEEC;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .queue-search-wrap {
            position: relative;
            margin-bottom: 12px;
        }

        .queue-search-input {
            width: 100%;
            height: 38px;
            padding: 0 34px 0 12px;
            border: 1px solid #E8DFDC;
            border-radius: 9px;
            background: #FAF8F7;
            font-size: 12.5px;
            color: #401B01;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .queue-search-input:focus {
            border-color: #F03737;
            background: #FFFFFF;
        }

        .queue-search-icon {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #8B7771;
            pointer-events: none;
        }

        .filter-pills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .filter-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            border-radius: 7px;
            font-size: 11.5px;
            font-weight: 600;
            text-decoration: none;
            background: #F4EEEC;
            color: #6B564D;
            transition: 0.15s ease;
        }

        .filter-pill:hover {
            background: #EADFD9;
            color: #401B01;
        }

        .filter-pill.active {
            background: #F03737;
            color: #FFFFFF;
        }

        .queue-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: calc(100vh - 300px);
            overflow-y: auto;
            padding-right: 2px;
        }

        .table-queue-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: #FFFFFF;
            border: 1.25px solid #EAE1DC;
            border-radius: 10px;
            padding: 12px 13px;
            transition: 0.15s ease;
        }

        .table-queue-card:hover {
            border-color: #D7B4AE;
            background: #FFFCFB;
        }

        .table-queue-card.selected {
            background: #FFF1EE;
            border: 1.6px solid #F03737;
        }

        .tq-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .tq-name {
            font-size: 14px;
            font-weight: 800;
            color: #2E1404;
        }

        .tq-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .tq-badge.selected-label {
            color: #F03737;
            background: transparent;
            padding: 0;
        }

        .tq-badge.siap-bayar {
            background: #FFF1EE;
            color: #F03737;
        }

        .tq-badge.lunas {
            background: #E0F9D9;
            color: #39744D;
        }

        .tq-badge.menunggu-auto {
            background: #FFF0CC;
            color: #9E6B12;
        }

        .bill-status-badge.waiting {
            background: #FFF0CC;
            color: #9E6B12;
        }

        .auto-pay-banner {
            background: #FFF9ED;
            border: 1.5px dashed #D99B1E;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
            text-align: center;
        }

        .auto-pay-banner h4 {
            font-size: 14px;
            font-weight: 800;
            color: #7A4F0A;
            margin-bottom: 5px;
        }

        .auto-pay-banner p {
            font-size: 12px;
            color: #7A6338;
            line-height: 1.45;
            margin-bottom: 12px;
        }

        .manual-status-select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1.3px solid #DDD2CE;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            color: #2E1404;
            background: #FFFFFF;
            outline: none;
        }

        .manual-status-select:focus {
            border-color: #F03737;
        }

        .method-static-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 9px;
            border: 1.4px solid #EAE1DC;
            background: #FAF7F5;
            color: #2E1404;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .method-static-pill.digital {
            border-color: #D99B1E;
            background: #FFF8E8;
            color: #7A4F0A;
        }

        .method-static-pill.digital.paid {
            border-color: #39744D;
            background: #E7F5EC;
            color: #1F7A43;
        }

        .tq-meta {
            font-size: 11px;
            color: #8B7771;
            margin-bottom: 8px;
        }

        .tq-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .tq-total {
            font-size: 13.5px;
            font-weight: 800;
            color: #2E1404;
        }

        .tq-arrow {
            font-size: 14px;
            color: #8B7771;
            font-weight: 700;
        }

        .tq-check {
            width: 19px;
            height: 19px;
            border-radius: 50%;
            border: 1.5px solid #F03737;
            color: #F03737;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
        }

        .queue-empty {
            text-align: center;
            padding: 26px 10px;
            font-size: 12.5px;
            color: #8B7771;
        }

        .queue-hint {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #F1EAE7;
            font-size: 11px;
            color: #8B7771;
            line-height: 1.4;
        }

        /* ================= RIGHT BILL PANEL ================= */
        .bill-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid #F0E8E5;
            margin-bottom: 14px;
        }

        .bill-title {
            font-size: 19px;
            font-weight: 800;
            color: #2E1404;
            margin-bottom: 4px;
        }

        .bill-subtitle {
            font-size: 11.5px;
            color: #8B7771;
        }

        .bill-status-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .bill-status-badge.unpaid {
            background: #FFF1EE;
            color: #F03737;
        }

        .bill-status-badge.paid {
            background: #E0F9D9;
            color: #39744D;
        }

        .bill-section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .bill-section-head h3 {
            font-size: 13.5px;
            font-weight: 700;
            color: #2E1404;
        }

        .bill-section-head span {
            font-size: 11.5px;
            color: #8B7771;
        }

        .bill-table-wrap {
            overflow-x: auto;
            margin-bottom: 14px;
        }

        .bill-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 440px;
        }

        .bill-table th {
            background: #FAF7F6;
            color: #8B7771;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 9px 10px;
            text-align: left;
            border-bottom: 1px solid #EFE7E4;
        }

        .bill-table th.num,
        .bill-table td.num {
            text-align: right;
        }

        .bill-table th.ctr,
        .bill-table td.ctr {
            text-align: center;
        }

        .bill-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #F2ECE9;
            font-size: 12.5px;
            color: #401B01;
            vertical-align: top;
        }

        .item-name {
            font-weight: 700;
            color: #2E1404;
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
            font-size: 12.5px;
            color: #6B564D;
        }

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F7F2EF;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }

        .total-box-label {
            font-size: 13.5px;
            font-weight: 700;
            color: #2E1404;
        }

        .total-box-value {
            font-size: 21px;
            font-weight: 800;
            color: #2E1404;
        }

        /* ================= PAYMENT METHODS ================= */
        .pay-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #2E1404;
            margin-bottom: 9px;
        }

        .method-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .method-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 10px;
            border-radius: 9px;
            border: 1.4px solid #E5DBD7;
            background: #FFFFFF;
            color: #6B564D;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.15s ease;
        }

        .method-btn:hover:not(:disabled) {
            border-color: #CEACA5;
        }

        .method-btn.active {
            border-color: #F03737;
            background: #FFF1EE;
            color: #F03737;
            font-weight: 700;
        }

        .method-btn:disabled {
            opacity: 0.72;
            cursor: default;
        }

        .method-check {
            display: none;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 1.4px solid #F03737;
            font-size: 9px;
            align-items: center;
            justify-content: center;
        }

        .method-btn.active .method-check {
            display: inline-flex;
        }

        /* ================= CASH & CHANGE ================= */
        .cash-grid {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 12px;
            align-items: end;
            margin-bottom: 12px;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: #7B665D;
            margin-bottom: 6px;
        }

        .nominal-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .nominal-prefix {
            position: absolute;
            left: 13px;
            font-size: 14px;
            font-weight: 800;
            color: #2E1404;
            pointer-events: none;
        }

        .nominal-input {
            width: 100%;
            height: 44px;
            padding: 0 12px 0 38px;
            border: 1.3px solid #DDD2CE;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 800;
            color: #2E1404;
            outline: none;
            background: #FFFFFF;
        }

        .nominal-input:focus {
            border-color: #F03737;
        }

        .nominal-input[readonly] {
            background: #FAF8F7;
        }

        .change-box {
            height: 44px;
            border-radius: 9px;
            background: #E7F5EC;
            color: #1F7A43;
            padding: 0 14px;
            display: flex;
            align-items: center;
            font-size: 15px;
            font-weight: 800;
        }

        .change-box.kurang {
            background: #FFF1EE;
            color: #C92A2A;
        }

        .quick-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 16px;
        }

        .quick-chip {
            border: 1px solid #EAE0DC;
            background: #F7F3F1;
            color: #5C463C;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s ease;
        }

        .quick-chip:hover {
            background: #FFF1EE;
            border-color: #F03737;
            color: #F03737;
        }

        /* ================= LIVE BARCODE BOX ================= */
        .kasir-barcode-box {
            display: none;
            margin-bottom: 16px;
            padding: 16px;
            border: 1.5px dashed #1F7A43;
            border-radius: 12px;
            background: #F4FBF6;
            text-align: center;
        }

        .kasir-barcode-box.show {
            display: block;
        }

        .kasir-barcode-pill {
            display: inline-block;
            background: #E0F9D9;
            color: #1F7A43;
            font-size: 10.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .kasir-barcode-title {
            font-size: 13.5px;
            font-weight: 800;
            color: #2E1404;
            margin-bottom: 8px;
        }

        .kasir-barcode-frame {
            display: inline-flex;
            padding: 8px;
            background: #FFFFFF;
            border: 1px solid #D5E8DC;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .kasir-barcode-frame img {
            width: 165px;
            height: 165px;
            display: block;
        }

        .kasir-barcode-bank {
            font-size: 11.5px;
            color: #401B01;
            margin-top: 4px;
            display: none;
        }

        .kasir-barcode-bank.show {
            display: block;
        }

        /* ================= CTAs ================= */
        .cta-primary {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 9px;
            background: #F03737;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.15s ease, transform 0.12s ease;
        }

        .cta-primary:hover:not(:disabled) {
            background: #D92B2B;
        }

        .cta-primary:disabled {
            background: #E3A0A0;
            cursor: not-allowed;
        }

        .cta-lunas-bar {
            width: 100%;
            height: 44px;
            border: 1.6px solid #F03737;
            border-radius: 9px;
            background: #FFFFFF;
            color: #F03737;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        .cta-caption {
            text-align: center;
            font-size: 11px;
            color: #8B7771;
            margin-top: 9px;
        }

        .empty-bill {
            text-align: center;
            padding: 60px 20px;
            color: #8B7771;
        }

        .empty-bill .icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .empty-bill h3 {
            font-size: 16px;
            color: #401B01;
            margin-bottom: 6px;
        }

        @media (max-width: 960px) {
            .pos-grid {
                grid-template-columns: 1fr;
            }
            .queue-list {
                max-height: 360px;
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
            .logo {
                margin-bottom: 10px;
            }
            .logo img {
                width: 76px;
                height: 76px;
            }
            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
            .main-content {
                padding: 16px 12px 24px;
            }
            .method-grid,
            .cash-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

@php
    $kasirName = auth('kasir')->user()?->name ?? auth()->user()?->name ?? 'Kasir';
@endphp

<div class="dashboard">

    @include('partials.kasir-sidebar', ['active' => 'transactions'])

    <main class="main-content">

        @include('partials.panel-header', [
            'title' => 'Transaksi Kasir Aktif',
            'subtitle' => 'Selamat datang, ' . $kasirName . '! Siap melayani pembayaran.',
            'role' => 'kasir',
            'userName' => $kasirName,
        ])

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="pos-grid">

            <!-- LEFT: ANTREAN MEJA -->
            <section class="panel-card">
                <div class="queue-header">
                    <h2>Antrean meja</h2>
                    <span class="queue-count-pill">{{ $orders->count() }} meja</span>
                </div>

                <form action="{{ route('kasir.transactions.index') }}" method="GET" class="queue-search-wrap">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <input
                        type="text"
                        name="search"
                        id="queueSearchInput"
                        class="queue-search-input"
                        placeholder="Cari meja atau pesanan..."
                        value="{{ request('search') }}"
                        autocomplete="off"
                    >
                    <span class="queue-search-icon">🔍</span>
                </form>

                <div class="filter-pills">
                    <a href="{{ route('kasir.transactions.index', array_filter(['filter' => 'all', 'search' => request('search')])) }}"
                       class="filter-pill {{ $filter === 'all' ? 'active' : '' }}">
                        Semua ({{ $allCount }})
                    </a>
                    <a href="{{ route('kasir.transactions.index', array_filter(['filter' => 'unpaid', 'search' => request('search')])) }}"
                       class="filter-pill {{ $filter === 'unpaid' ? 'active' : '' }}">
                        Siap bayar ({{ $unpaidCount }})
                    </a>
                    <a href="{{ route('kasir.transactions.index', array_filter(['filter' => 'paid', 'search' => request('search')])) }}"
                       class="filter-pill {{ $filter === 'paid' ? 'active' : '' }}">
                        Lunas ({{ $paidCount }})
                    </a>
                </div>

                <div class="queue-list" id="queueList">
                    @forelse($orders as $order)
                        @php
                            $isPaidOrder = strtolower($order->transaction?->payment_status ?? '') === 'berhasil';
                            $isDigitalOrder = in_array($order->payment_method, ['QRIS', 'Transfer'], true);
                            $isSelected = $selectedOrder && $selectedOrder->id === $order->id;
                            $rawTable = $order->diningTable?->table_number ?? 'Tanpa Meja';
                            $tableDisplay = str_starts_with(strtolower($rawTable), 'meja') ? $rawTable : 'Meja ' . $rawTable;
                            $itemQtySum = (int) $order->items->sum('quantity');
                            $timeFormatted = $order->ordered_at ? $order->ordered_at->format('H:i') : '-';
                            $orderSearchBlob = strtolower($tableDisplay . ' ' . $order->order_number . ' ' . ($order->customer_name ?? ''));
                        @endphp

                        <a href="{{ route('kasir.transactions.index', array_filter(['order_id' => $order->id, 'filter' => $filter, 'search' => request('search')])) }}"
                           class="table-queue-card {{ $isSelected ? 'selected' : '' }}"
                           data-search="{{ $orderSearchBlob }}">
                            <div class="tq-top">
                                <span class="tq-name">{{ $tableDisplay }}</span>
                                @if($isSelected)
                                    <span class="tq-badge selected-label">Dipilih</span>
                                @elseif($isPaidOrder)
                                    <span class="tq-badge lunas">Lunas</span>
                                @elseif($isDigitalOrder)
                                    <span class="tq-badge menunggu-auto">Menunggu</span>
                                @else
                                    <span class="tq-badge siap-bayar">Menunggu Bayar</span>
                                @endif
                            </div>

                            <div class="tq-meta">
                                @if(!empty($order->customer_name))
                                    <strong>👤 {{ $order->customer_name }}</strong> •
                                @endif
                                {{ $order->order_number }} • {{ $itemQtySum }} item • {{ $timeFormatted }}
                            </div>

                            <div class="tq-bottom">
                                <span class="tq-total">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
                                @if($isSelected)
                                    <span class="tq-check">✓</span>
                                @else
                                    <span class="tq-arrow">&rsaquo;</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="queue-empty">
                            Belum ada antrean pesanan pada filter ini.
                        </div>
                    @endforelse
                </div>

                <div class="queue-hint">
                    <span>ⓘ</span>
                    <span>Pilih meja untuk melihat tagihan dan memproses pembayaran.</span>
                </div>
            </section>

            <!-- RIGHT: TAGIHAN MEJA -->
            <section class="panel-card">
                @if($selectedOrder)
                    @php
                        $isPaidSelected = strtolower($selectedOrder->transaction?->payment_status ?? '') === 'berhasil';
                        $isDigitalSelected = in_array($selectedOrder->payment_method, ['QRIS', 'Transfer'], true);
                        $rawTxStatus = $selectedOrder->transaction?->payment_status;
                        $rawSelTable = $selectedOrder->diningTable?->table_number ?? 'Tanpa Meja';
                        $selTableLabel = str_starts_with(strtolower($rawSelTable), 'meja') ? $rawSelTable : 'Meja ' . $rawSelTable;
                        $menuCount = $selectedOrder->items->count();
                        $totalQty = (int) $selectedOrder->items->sum('quantity');
                        $subtotalVal = (float) ($selectedOrder->subtotal_amount > 0 ? $selectedOrder->subtotal_amount : $selectedOrder->items->sum('subtotal'));
                        $taxVal = (float) ($selectedOrder->tax_amount ?? max(0, (float) $selectedOrder->total_amount - $subtotalVal));
                        $totalVal = (float) $selectedOrder->total_amount;
                        $orderedAtLabel = $selectedOrder->ordered_at ? $selectedOrder->ordered_at->format('d/m/Y H:i') : '-';
                        $selectedMethod = $isDigitalSelected
                            ? $selectedOrder->payment_method
                            : ($selectedOrder->transaction?->payment_method ?? 'Tunai');
                        $initialPaidAmount = $isPaidSelected
                            ? max($totalVal, (float) ($lastPaidAmount ?? $totalVal))
                            : $totalVal;
                        $initialChange = max(0, $initialPaidAmount - $totalVal);

                        $topBadgeClass = $isPaidSelected ? 'paid' : ($isDigitalSelected ? 'waiting' : 'unpaid');
                        $topBadgeLabel = $isPaidSelected
                            ? 'Lunas'
                            : ($isDigitalSelected ? 'Menunggu' : ($rawTxStatus ?? 'Menunggu Pembayaran'));

                        $ceil50k = (int) (ceil($totalVal / 50000) * 50000);
                        $ceil100k = (int) (ceil($totalVal / 100000) * 100000);
                        $quickOptions = array_values(array_unique(array_filter([
                            (int) $totalVal,
                            $ceil50k > $totalVal ? $ceil50k : null,
                            $ceil100k > $totalVal && $ceil100k !== $ceil50k ? $ceil100k : null,
                            $ceil100k + 50000 > $totalVal && count([$ceil50k, $ceil100k]) < 3 ? $ceil100k + 50000 : null,
                        ])));
                    @endphp

                    <div class="bill-header">
                        <div>
                            <h2 class="bill-title">Tagihan {{ $selTableLabel }}</h2>
                            <div class="bill-subtitle">
                                {{ $selectedOrder->order_number }} • {{ $orderedAtLabel }} • Makan di tempat
                                @if(!empty($selectedOrder->customer_name))
                                    • <strong>Pelanggan: {{ $selectedOrder->customer_name }}</strong>
                                @endif
                            </div>
                        </div>

                        <span class="bill-status-badge {{ $topBadgeClass }}">
                            {{ $topBadgeLabel }}
                        </span>
                    </div>

                    <div class="bill-section-head">
                        <h3>Rincian pesanan</h3>
                        <span>{{ $menuCount }} menu • {{ $totalQty }} item</span>
                    </div>

                    <div class="bill-table-wrap">
                        <table class="bill-table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="ctr">Jumlah</th>
                                    <th class="num">Harga</th>
                                    <th class="num">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($selectedOrder->items as $item)
                                    <tr>
                                        <td>
                                            <div class="item-name">{{ $item->menu?->name ?? 'Menu #' . $item->menu_id }}</div>
                                            @if($item->note)
                                                <div class="item-note">{{ $item->note }}</div>
                                            @endif
                                        </td>
                                        <td class="ctr">{{ $item->quantity }}</td>
                                        <td class="num">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                                        <td class="num"><strong>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</strong></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center;color:#8B7771;padding:18px;">Tidak ada rincian item.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="summary-rows">
                        <div class="summary-row">
                            <span>Subtotal ({{ $totalQty }} item)</span>
                            <strong>Rp {{ number_format($subtotalVal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Pajak restoran (10%)</span>
                            <strong>Rp {{ number_format($taxVal, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="total-box">
                        <span class="total-box-label">Total tagihan</span>
                        <span class="total-box-value">Rp {{ number_format($totalVal, 0, ',', '.') }}</span>
                    </div>

                    @if($isDigitalSelected)
                        {{-- QRIS / TRANSFER: OTOMATIS (MENUNGGU / LUNAS) - TANPA UBAH MANUAL --}}
                        <div class="pay-label">Metode pembayaran</div>
                        <div class="method-static-pill digital {{ $isPaidSelected ? 'paid' : '' }}">
                            <span>{{ $selectedOrder->payment_method === 'Transfer' ? '🏦' : '📱' }}</span>
                            <span>{{ $selectedOrder->payment_method }} • Otomatis ({{ $isPaidSelected ? 'Lunas' : 'Menunggu' }})</span>
                        </div>

                        @if(!$isPaidSelected)
                            @php
                                $digitalBarcode = $selectedOrder->payment_method === 'Transfer'
                                    ? $kasirTransferBarcode
                                    : $kasirQrisBarcode;
                            @endphp
                            <div class="auto-pay-banner">
                                <h4>⏳ Status Pembayaran: Menunggu</h4>
                                <p>
                                    Pembayaran via <strong>{{ $selectedOrder->payment_method }}</strong> diperbarui otomatis oleh sistem (<strong>Menunggu</strong> → <strong>Lunas</strong>). Kasir tidak perlu mengubah status pembayaran secara manual.
                                </p>

                                @if($digitalBarcode)
                                    <div class="kasir-barcode-frame">
                                        <img src="{{ $digitalBarcode['qr_image'] }}" alt="Barcode Pembayaran {{ $digitalBarcode['method'] }}">
                                    </div>
                                    <div style="font-size:14px;font-weight:800;color:#F03737;">
                                        Rp {{ number_format($totalVal, 0, ',', '.') }}
                                    </div>
                                    @if($digitalBarcode['method'] === 'Transfer')
                                        <div style="font-size:11.5px;color:#401B01;margin-top:4px;">
                                            <strong>{{ $digitalBarcode['bank_name'] }}</strong> • {{ $digitalBarcode['account_number'] }} • a.n. {{ $digitalBarcode['account_holder'] }}
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <a href="{{ route('kasir.orders.kitchen-receipt', $selectedOrder->id) }}"
                               style="display:flex;align-items:center;justify-content:center;gap:6px;width:100%;padding:11px 14px;border-radius:10px;background:#B45309;color:#FFFFFF;font-size:12.5px;font-weight:800;text-decoration:none;margin-top:10px;">
                                🍳 Cetak Struk Dapur (Tanpa Harga)
                            </a>
                        @else
                            <div class="cta-lunas-bar">LUNAS</div>

                            @if($selectedOrder->transaction)
                                <div style="display:grid;grid-template-columns:1.25fr 1fr;gap:8px;">
                                    <a href="{{ route('kasir.transactions.receipt', ['transaction' => $selectedOrder->transaction->id, 'type' => 'pelanggan', 'paid_amount' => (int) $initialPaidAmount]) }}"
                                       class="cta-primary"
                                       style="font-size:12px;padding:12px 10px;">
                                        🧾 Cetak Struk Pelanggan • Rp {{ number_format($totalVal, 0, ',', '.') }}
                                    </a>
                                    <a href="{{ route('kasir.transactions.receipt', ['transaction' => $selectedOrder->transaction->id, 'type' => 'dapur']) }}"
                                       style="display:flex;align-items:center;justify-content:center;gap:5px;border-radius:10px;background:#B45309;color:#FFFFFF;font-size:12px;font-weight:800;text-decoration:none;padding:12px 10px;text-align:center;">
                                        🍳 Cetak Struk Dapur
                                    </a>
                                </div>
                            @endif
                        @endif
                    @else
                        {{-- TUNAI: MENUNGGU PEMBAYARAN, STATUS DIPILIH MANUAL OLEH KASIR --}}
                        <form action="{{ route('kasir.transactions.store', $selectedOrder->id) }}" method="POST" id="posPaymentForm">
                            @csrf
                            <input type="hidden" name="redirect_to" value="transactions">
                            <input type="hidden" name="payment_method" id="paymentMethodInput" value="Tunai">

                            <div class="pay-label">Metode pembayaran</div>
                            <div class="method-static-pill">
                                <span>💵</span>
                                <span>Tunai (Bayar di Kasir • Manual)</span>
                            </div>

                            @if(!$isPaidSelected)
                                <div style="margin-bottom:14px;">
                                    <label class="field-label" for="kasirPaymentStatusSelect">Status pembayaran (dipilih manual)</label>
                                    <select name="payment_status" id="kasirPaymentStatusSelect" class="manual-status-select" required>
                                        <option value="Berhasil" {{ ($rawTxStatus ?? '') === 'Berhasil' ? 'selected' : '' }}>Lunas / Berhasil</option>
                                        <option value="Menunggu" {{ ($rawTxStatus ?? 'Menunggu') === 'Menunggu' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                        <option value="Gagal" {{ ($rawTxStatus ?? '') === 'Gagal' ? 'selected' : '' }}>Gagal</option>
                                    </select>
                                </div>

                                <div class="cash-grid">
                                    <div>
                                        <label class="field-label" for="paidAmountInput">Nominal bayar</label>
                                        <div class="nominal-input-wrap">
                                            <span class="nominal-prefix">Rp</span>
                                            <input
                                                type="number"
                                                name="paid_amount"
                                                id="paidAmountInput"
                                                class="nominal-input"
                                                min="0"
                                                step="500"
                                                value="{{ (int) $initialPaidAmount }}"
                                                data-total="{{ (int) $totalVal }}"
                                            >
                                        </div>
                                    </div>

                                    <div>
                                        <span class="field-label">Kembalian</span>
                                        <div class="change-box" id="changeBox">
                                            Rp {{ number_format($initialChange, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="quick-chips" id="quickChipsRow">
                                    @foreach($quickOptions as $idx => $amountOpt)
                                        <button type="button" class="quick-chip" data-amount="{{ $amountOpt }}">
                                            {{ $idx === 0 ? 'Uang pas' : 'Rp ' . number_format($amountOpt, 0, ',', '.') }}
                                        </button>
                                    @endforeach
                                </div>

                                <button type="submit" class="cta-primary" id="submitPaymentBtn">
                                    Proses pembayaran • Rp {{ number_format($totalVal, 0, ',', '.') }}
                                </button>
                                <p class="cta-caption" id="paymentHelperCaption">
                                    Pilih status pembayaran secara manual untuk pesanan tunai.
                                </p>

                                <a href="{{ route('kasir.orders.kitchen-receipt', $selectedOrder->id) }}"
                                   style="display:flex;align-items:center;justify-content:center;gap:6px;width:100%;padding:11px 14px;border-radius:10px;background:#B45309;color:#FFFFFF;font-size:12.5px;font-weight:800;text-decoration:none;margin-top:10px;">
                                    🍳 Cetak Struk Dapur (Tanpa Harga)
                                </a>
                            @else
                                <div class="cash-grid">
                                    <div>
                                        <span class="field-label">Nominal bayar</span>
                                        <div class="nominal-input-wrap">
                                            <span class="nominal-prefix">Rp</span>
                                            <input
                                                type="number"
                                                id="paidAmountInput"
                                                class="nominal-input"
                                                value="{{ (int) $initialPaidAmount }}"
                                                data-total="{{ (int) $totalVal }}"
                                                readonly
                                            >
                                        </div>
                                    </div>

                                    <div>
                                        <span class="field-label">Kembalian</span>
                                        <div class="change-box" id="changeBox">
                                            Rp {{ number_format($initialChange, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="cta-lunas-bar">LUNAS</div>

                                @if($selectedOrder->transaction)
                                    <div style="display:grid;grid-template-columns:1.25fr 1fr;gap:8px;margin-bottom:12px;">
                                        <a href="{{ route('kasir.transactions.receipt', ['transaction' => $selectedOrder->transaction->id, 'type' => 'pelanggan', 'paid_amount' => (int) $initialPaidAmount]) }}"
                                           class="cta-primary"
                                           style="font-size:12px;padding:12px 10px;">
                                            🧾 Cetak Struk Pelanggan • Rp {{ number_format($totalVal, 0, ',', '.') }}
                                        </a>
                                        <a href="{{ route('kasir.transactions.receipt', ['transaction' => $selectedOrder->transaction->id, 'type' => 'dapur']) }}"
                                           style="display:flex;align-items:center;justify-content:center;gap:5px;border-radius:10px;background:#B45309;color:#FFFFFF;font-size:12px;font-weight:800;text-decoration:none;padding:12px 10px;text-align:center;">
                                            🍳 Cetak Struk Dapur
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </form>

                        @if($isPaidSelected && $selectedOrder->transaction)
                            <form action="{{ route('kasir.transactions.update-status', $selectedOrder->transaction->id) }}" method="POST" style="display:flex;gap:8px;align-items:center;padding-top:10px;border-top:1px solid #EFE7E4;">
                                @csrf
                                @method('PATCH')
                                <span style="font-size:11.5px;color:#7B665D;font-weight:600;white-space:nowrap;">Ubah status tunai:</span>
                                <select name="payment_status" class="manual-status-select" style="height:36px;font-size:12px;">
                                    <option value="Berhasil" {{ $rawTxStatus === 'Berhasil' ? 'selected' : '' }}>Lunas / Berhasil</option>
                                    <option value="Menunggu" {{ $rawTxStatus === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Gagal" {{ $rawTxStatus === 'Gagal' ? 'selected' : '' }}>Gagal</option>
                                </select>
                                <button type="submit" style="border:none;background:#76513B;color:#fff;padding:0 14px;height:36px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;">
                                    Simpan
                                </button>
                            </form>
                        @endif
                    @endif
                @else
                    <div class="empty-bill">
                        <div class="icon">🧾</div>
                        <h3>Belum Ada Tagihan Dipilih</h3>
                        <p>Pesanan pelanggan yang masuk akan otomatis muncul di antrean meja sebelah kiri.</p>
                    </div>
                @endif
            </section>

        </div>

    </main>

</div>

<script>
    (function () {
        // Live search on Antrean meja cards
        const searchInput = document.getElementById('queueSearchInput');
        const queueCards = document.querySelectorAll('.table-queue-card');

        if (searchInput && queueCards.length > 0) {
            searchInput.addEventListener('input', function () {
                const kw = this.value.trim().toLowerCase();
                queueCards.forEach(function (card) {
                    const blob = card.getAttribute('data-search') || '';
                    card.style.display = (!kw || blob.includes(kw)) ? '' : 'none';
                });
            });
        }

        // Manual Tunai live change calculation
        const paidInput = document.getElementById('paidAmountInput');
        const changeBox = document.getElementById('changeBox');
        const statusSelect = document.getElementById('kasirPaymentStatusSelect');
        const quickChips = document.querySelectorAll('.quick-chip[data-amount]');
        const submitBtn = document.getElementById('submitPaymentBtn');
        const helperCaption = document.getElementById('paymentHelperCaption');

        if (!paidInput || !changeBox) return;

        const total = parseFloat(paidInput.getAttribute('data-total') || '0');
        const isReadOnly = paidInput.hasAttribute('readonly');

        function formatRp(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function updateCalculation() {
            const paid = parseFloat(paidInput.value || '0');
            const diff = paid - total;
            const selectedStatus = statusSelect ? statusSelect.value : 'Berhasil';

            if (isReadOnly) {
                changeBox.textContent = formatRp(Math.max(0, diff));
                changeBox.classList.remove('kurang');
                return;
            }

            if (selectedStatus !== 'Berhasil') {
                changeBox.textContent = diff >= 0 ? formatRp(diff) : 'Rp 0';
                changeBox.classList.remove('kurang');
                if (submitBtn) submitBtn.disabled = false;
                if (helperCaption) {
                    helperCaption.textContent = 'Status tunai akan disimpan sebagai: ' + selectedStatus + '.';
                }
                return;
            }

            if (diff < 0) {
                changeBox.textContent = 'Kurang ' + formatRp(Math.abs(diff));
                changeBox.classList.add('kurang');
                if (submitBtn) submitBtn.disabled = true;
                if (helperCaption) {
                    helperCaption.textContent = 'Nominal uang diterima masih kurang dari total tagihan.';
                }
            } else {
                changeBox.textContent = formatRp(diff);
                changeBox.classList.remove('kurang');
                if (submitBtn) submitBtn.disabled = false;
                if (helperCaption) {
                    helperCaption.textContent = 'Pastikan uang tunai diterima sebelum menyimpan status Lunas.';
                }
            }
        }

        if (!isReadOnly) {
            quickChips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    paidInput.value = this.getAttribute('data-amount');
                    updateCalculation();
                });
            });

            paidInput.addEventListener('input', updateCalculation);
            if (statusSelect) {
                statusSelect.addEventListener('change', updateCalculation);
            }
        }

        updateCalculation();
    })();
</script>

</body>
</html>
