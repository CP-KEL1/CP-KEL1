<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Status Pesanan - KEDAI KARO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #eeeeec;
            color: #401B01;
        }
        .app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: 0 auto;
            background: #FFFFFF;
            padding-bottom: 78px;
        }
        .header {
            height: 56px;
            background: #9B8989;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .back {
            color: #FFFFFF;
            text-decoration: none;
            font-size: 22px;
            line-height: 1;
        }
        .header h2 { font-size: 16px; font-weight: 600; }
        .content { padding: 16px; }
        .search-card {
            background: #FAF6F4;
            border: 1px solid #EDE4E0;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 16px;
        }
        .search-card label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .search-row {
            display: flex;
            gap: 8px;
        }
        .search-row input {
            flex: 1;
            padding: 9px 11px;
            border: 1px solid #E6DDDD;
            border-radius: 8px;
            font-size: 12px;
            font-family: inherit;
        }
        .search-row button {
            border: none;
            background: #897070;
            color: #FFFFFF;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .alert-err {
            background: #FCE5E5;
            color: #F03737;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .order-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border: 1px solid #EDE4E0;
            border-radius: 11px;
            padding: 12px;
            margin-bottom: 10px;
            text-decoration: none;
            color: #401B01;
        }
        .order-num { font-size: 12px; font-weight: 700; margin-bottom: 3px; }
        .order-meta { font-size: 10px; color: #897070; }
        .status-pill {
            font-size: 10px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: #EDE4E0;
            color: #401B01;
            white-space: nowrap;
        }
        .status-selesai { background: #e1f5e8; color: #009900; }
        .empty {
            text-align: center;
            padding: 36px 12px;
            color: #897070;
            font-size: 12px;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>
<body>

<div class="app">
    <header class="header">
        <div class="header-left">
            <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Lacak Status Pesanan</h2>
        </div>

        <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
            🔔
            <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                {{ ($customerPriceUpdates ?? collect())->count() }}
            </span>
        </button>
    </header>

    <main class="content">
        <div class="search-card">
            <form action="{{ route('customer.orders.track', ['qr_code' => $table->qr_code]) }}" method="GET">
                <label for="orderNumberInput">Cari Berdasarkan Nomor Pesanan ({{ $table->table_number }})</label>
                <div class="search-row">
                    <input type="text" id="orderNumberInput" name="order_number" value="{{ request('order_number') }}" placeholder="Contoh: KK-2026..." required>
                    <button type="submit">Lacak</button>
                </div>
            </form>
        </div>

        @if(!empty($searchError))
            <div class="alert-err">{{ $searchError }}</div>
        @endif

        <div class="section-title">Pesanan Anda di {{ $table->table_number }}</div>

        @forelse($orders as $ord)
            <a href="{{ route('customer.order.success', ['qr_code' => $table->qr_code, 'order_number' => $ord->order_number]) }}"
               class="order-card">
                <div>
                    <div class="order-num">{{ $ord->order_number }}</div>
                    <div class="order-meta">
                        {{ $ord->ordered_at ? \Carbon\Carbon::parse($ord->ordered_at)->format('d/m/Y H:i') : '-' }}
                        • Rp. {{ number_format((float) $ord->total_amount, 0, ',', '.') }}
                    </div>
                </div>
                <span class="status-pill {{ $ord->order_status === 'Selesai' ? 'status-selesai' : '' }}">
                    {{ $ord->order_status }} &rsaquo;
                </span>
            </a>
        @empty
            <div class="empty">
                Belum ada riwayat pesanan pada sesi ini. Silakan buat pesanan terlebih dahulu atau cari menggunakan nomor pesanan.
            </div>
        @endforelse
    </main>

    @include('customer.partials.bottom-nav', [
        'qrCode' => $table->qr_code,
        'activeTab' => 'home',
        'cartCount' => $cartCount ?? 0,
    ])
</div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

</body>
</html>
