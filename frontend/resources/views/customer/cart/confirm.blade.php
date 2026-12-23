<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - KEDAI KARO</title>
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
            padding-bottom: 90px;
            position: relative;
        }
        .header {
            height: 70px;
            background: #9B8989;
            color: #FFFFFF;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            position: relative;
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
        .header h2 {
            font-size: 16px;
            font-weight: 600;
        }
        .table-circle {
            position: absolute;
            left: 50%;
            bottom: -28px;
            transform: translateX(-50%);
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 3px solid #9B8989;
            color: #401B01;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
            line-height: 1.2;
            padding: 4px;
        }
        .content {
            padding: 40px 16px 20px;
        }
        .alert-err {
            background: #FCE5E5;
            color: #F03737;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 12px;
        }
        .review-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 0;
            border-bottom: 1px solid #EDE4E0;
        }
        .review-thumb {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: #EDE4E0;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .review-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .review-info { flex: 1; min-width: 0; }
        .review-name { font-size: 13px; font-weight: 700; color: #401B01; }
        .review-price { font-size: 11px; color: #897070; font-weight: 600; margin: 2px 0; }
        .review-meta { font-size: 10px; color: #897070; }
        .note-pill {
            display: inline-block;
            background: #FCE5E5;
            color: #F03737;
            font-size: 9px;
            padding: 2px 8px;
            border-radius: 8px;
            margin-top: 3px;
        }
        .qty-badge {
            font-size: 12px;
            font-weight: 700;
            color: #401B01;
            background: #EDE4E0;
            padding: 4px 10px;
            border-radius: 8px;
        }
        .card {
            margin-top: 16px;
            padding: 14px;
            border: 1px solid #EDE4E0;
            border-radius: 12px;
            background: #FFFFFF;
        }
        .card h3 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .sum-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #897070;
            margin-bottom: 7px;
        }
        .sum-total {
            border-top: 1px solid #EDE4E0;
            padding-top: 10px;
            margin-top: 8px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 700;
            color: #401B01;
        }
        .sum-total .red { color: #F03737; }
        .pay-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 11px;
            border: 1px solid #EDE4E0;
            border-radius: 9px;
            margin-bottom: 8px;
            cursor: pointer;
            font-size: 12px;
        }
        .pay-option:last-child { margin-bottom: 0; }
        .pay-option input { accent-color: #009900; margin-right: 8px; }
        .pay-left { display: flex; align-items: center; font-weight: 600; }
        .pay-tag { font-size: 10px; color: #897070; }
        .pay-helper-note {
            margin-top: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            background: #faf6f4;
            font-size: 10.5px;
            color: #7c675b;
            line-height: 1.45;
        }
        .bottom-bar {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 430px;
            background: #FFFFFF;
            border-top: 1px solid #EDE4E0;
            padding: 12px 16px;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 10px;
            z-index: 60;
        }
        .btn-edit {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EDE4E0;
            color: #401B01;
            text-decoration: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-confirm {
            border: none;
            background: #F03737;
            color: #FFFFFF;
            border-radius: 10px;
            padding: 12px;
            font-size: 12px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
        }
        .btn-confirm:disabled {
            background: #c7bdbb;
            cursor: not-allowed;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>
<body>

@php
    $menuCollection = $menus->keyBy('id');
    $hasUnavailableItems = count($unavailableMenuIds) > 0;
@endphp

<div class="app">
    <header class="header">
        <div class="header-left">
            <a href="{{ route('customer.cart.index', ['qr_code' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Konfirmasi Pesanan</h2>
        </div>

        <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
            🔔
            <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                {{ ($customerPriceUpdates ?? collect())->count() }}
            </span>
        </button>

        <div class="table-circle">
            {{ $table->table_number }}
        </div>
    </header>

    <main class="content">
        @if($errors->any())
            <div class="alert-err">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if($hasUnavailableItems)
            <div class="alert-err">
                Ada menu yang stoknya habis atau tidak tersedia. Silakan kembali ke keranjang untuk menyesuaikan.
            </div>
        @endif

        @foreach($cart as $menuId => $item)
            @php
                $menu = $menuCollection->get((int) $menuId);
                $quantity = (int) ($item['quantity'] ?? 0);
                $addonPrice = (float) ($item['addon_price'] ?? 0);
                $unitPrice = $menu ? ((float) $menu->price + $addonPrice) : 0;
            @endphp
            <div class="review-item">
                @if($menu && $menu->image_path)
                    <img src="{{ asset('storage/' . $menu->image_path) }}" class="review-thumb" alt="{{ $menu->name }}">
                @else
                    <div class="review-thumb">🍽️</div>
                @endif

                <div class="review-info">
                    <div class="review-name">{{ $menu ? $menu->name : 'Menu tidak tersedia' }}</div>
                    @if($menu)
                        <div class="review-price" data-menu-price-id="{{ $menu->id }}">
                            Rp. {{ number_format($unitPrice, 0, ',', '.') }}
                        </div>
                    @endif
                    @if(!empty($item['variant']) || !empty($item['addons']))
                        <div class="review-meta">
                            {{ $item['variant'] ?? '' }}
                            @if(!empty($item['addons']))
                                {{ !empty($item['variant']) ? ' • ' : '' }}+ {{ implode(', ', $item['addons']) }}
                            @endif
                        </div>
                    @endif
                    @if(!empty($item['note']))
                        <span class="note-pill">Catatan: {{ $item['note'] }}</span>
                    @endif
                </div>

                <div class="qty-badge">{{ $quantity }}x</div>
            </div>
        @endforeach

        <form action="{{ route('customer.checkout', ['qr_code' => $table->qr_code]) }}" method="POST" id="confirmCheckoutForm">
            @csrf

            <section class="card">
                <h3>Ringkasan Pesanan</h3>
                <div class="sum-row">
                    <span>Subtotal:</span>
                    <span>Rp. {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
                    <span>Pajak (10%):</span>
                    <span>Rp. {{ number_format($tax, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row sum-total">
                    <span>Total:</span>
                    <span class="red">Rp. {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </section>

            <section class="card">
                <h3>Nama Pelanggan</h3>
                <div style="display:flex;align-items:center;gap:8px;background:#faf5f2;border:1px solid #e4d6ce;border-radius:8px;padding:9px 12px;">
                    <span style="font-size:15px;flex-shrink:0;">👤</span>
                    <input
                        type="text"
                        id="customerNameInput"
                        name="customer_name"
                        maxlength="100"
                        value="{{ old('customer_name', $customerName ?? '') }}"
                        placeholder="Masukkan nama Anda (agar diketahui kasir)"
                        autocomplete="name"
                        style="flex:1;min-width:0;border:none;background:transparent;outline:none;font-size:12.5px;color:#401B01;font-family:inherit;"
                    >
                </div>
                <div style="font-size:10px;color:#897070;margin-top:6px;">
                    Nama ini akan tampil di layar Kasir bersama nomor meja Anda.
                </div>
            </section>

            <section class="card">
                <h3>Metode Pembayaran</h3>

                <label class="pay-option">
                    <span class="pay-left">
                        <input type="radio" name="payment_method" value="Tunai" checked>
                        Bayar di Kasir
                    </span>
                    <span class="pay-tag">Bayar Manual di Kasir</span>
                </label>

                <label class="pay-option">
                    <span class="pay-left">
                        <input type="radio" name="payment_method" value="QRIS">
                        QRIS
                    </span>
                </label>

                <div class="pay-helper-note">
                    Untuk metode <strong>QRIS</strong>, barcode pembayaran sesuai nominal pesanan akan muncul otomatis setelah pesanan dibuat. Status pembayaran hanya <strong>Menunggu</strong> / <strong>Lunas</strong> tanpa verifikasi manual kasir.
                </div>
            </section>

            <div class="bottom-bar">
                <a href="{{ route('customer.cart.index', ['qr_code' => $table->qr_code]) }}" class="btn-edit">
                    Edit Pesanan
                </a>

                <button type="submit"
                        class="btn-confirm"
                        id="confirmOrderBtn"
                        {{ $hasUnavailableItems || $total <= 0 ? 'disabled' : '' }}>
                    Konfirmasi Pesanan (Rp. {{ number_format($total, 0, ',', '.') }})
                </button>
            </div>
        </form>
    </main>
</div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

</body>
</html>
