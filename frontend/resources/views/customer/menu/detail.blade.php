<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu->name }} - KEDAI KARO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #eeeeec;
            font-family: 'Poppins', Arial, sans-serif;
            color: #401B01;
        }
        .app {
            max-width: 430px;
            min-height: 100vh;
            margin: auto;
            background: #FFFFFF;
            padding-bottom: 30px;
        }
        .header {
            height: 56px;
            background: #9B8989;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            gap: 10px;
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
        .header-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .table-pill {
            font-size: 11px;
            background: rgba(255, 255, 255, 0.22);
            padding: 4px 9px;
            border-radius: 999px;
        }
        .menu-image {
            width: 100%;
            height: 250px;
            background: #EDE4E0;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .image-placeholder { font-size: 80px; }
        .content { padding: 18px; }
        .title-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
        }
        .menu-name {
            font-size: 19px;
            font-weight: 700;
            color: #401B01;
        }
        .price {
            font-size: 16px;
            font-weight: 700;
            color: #401B01;
            white-space: nowrap;
        }
        .description {
            font-size: 12px;
            line-height: 1.6;
            color: #897070;
            margin-bottom: 10px;
        }
        .meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #EDE4E0;
            font-size: 12px;
        }
        .rating {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: #401B01;
        }
        .stock {
            font-size: 11px;
            color: #009900;
            font-weight: 600;
        }
        .stock.out {
            color: #F03737;
        }
        .section-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #401B01;
            margin-bottom: 9px;
        }
        .pill-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .pill-option {
            position: relative;
        }
        .pill-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .pill-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 10px;
            border: 1px solid #E6DDDD;
            background: #FFFFFF;
            color: #401B01;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .pill-option input:checked + .pill-label {
            background: #897070;
            color: #FFFFFF;
            border-color: #897070;
            font-weight: 600;
        }
        .note-input {
            width: 100%;
            border: 1px solid #E6DDDD;
            border-radius: 10px;
            padding: 11px 12px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            margin-bottom: 18px;
            color: #401B01;
        }
        .note-input:focus {
            border-color: #897070;
        }
        .qty-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quantity button {
            width: 30px;
            height: 30px;
            border: 1px solid #E6DDDD;
            background: #EDE4E0;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 600;
            color: #401B01;
            cursor: pointer;
        }
        .quantity input {
            width: 38px;
            text-align: center;
            border: none;
            font-size: 14px;
            font-weight: 700;
            color: #401B01;
            outline: none;
        }
        .add-button {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 12px;
            background: #897070;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .add-button:disabled {
            background: #c5bdbb;
            cursor: not-allowed;
        }
        .alert-err {
            background: #FCE5E5;
            color: #F03737;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 14px;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>

<body>

@php
    $isAvailable = $menu->availability_status === 'Tersedia' && $menu->stock > 0;
@endphp

<div class="app">

    <header class="header">
        <div class="header-left">
            <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Detail Menu</h2>
        </div>

        <div class="header-right">
            <span class="table-pill">{{ $table->table_number }}</span>
            <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
                🔔
                <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                    {{ ($customerPriceUpdates ?? collect())->count() }}
                </span>
            </button>
        </div>
    </header>

    <div class="menu-image">
        @if($menu->image_path)
            <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}">
        @else
            <span class="image-placeholder">🍽️</span>
        @endif
    </div>

    <main class="content">
        @if(session('error'))
            <div class="alert-err">{{ session('error') }}</div>
        @endif

        <div class="title-row">
            <h1 class="menu-name">{{ $menu->name }}</h1>
            <div class="price" data-menu-price-id="{{ $menu->id }}">
                @if($menu->hasRecentPriceUpdate())
                    <span class="kk-cust-old-price">
                        Rp {{ number_format($menu->previous_price, 0, ',', '.') }}
                    </span>
                @endif
                Rp. {{ number_format($menu->price, 0, ',', '.') }}
            </div>
        </div>

        <p class="description">
            {{ $menu->description ?: 'Nikmati pilihan menu lezat dari KEDAI KARO.' }}
        </p>

        <div class="meta-row">
            <span class="rating">
                <span style="color:#F4C430;">★</span> 4.8 • {{ $menu->category->name ?? 'Menu' }}
            </span>
            <span class="stock {{ $isAvailable ? '' : 'out' }}">
                @if($isAvailable)
                    Stok tersedia: {{ $menu->stock }}
                @else
                    Menu sedang tidak tersedia
                @endif
            </span>
        </div>

        <form method="POST" action="{{ route('customer.cart.store', $table->qr_code) }}">
            @csrf
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">

            <label class="section-label">Pilih Varian</label>
            <div class="pill-group">
                @foreach($variants as $index => $variant)
                    <label class="pill-option">
                        <input type="radio"
                               name="variant"
                               value="{{ $variant }}"
                               {{ $index === 0 ? 'checked' : '' }}>
                        <span class="pill-label">{{ $variant }}</span>
                    </label>
                @endforeach
            </div>

            @if(!empty($addons))
                <label class="section-label">Tambahan</label>
                <div class="pill-group">
                    @foreach($addons as $addon)
                        <label class="pill-option">
                            <input type="checkbox"
                                   name="addons[]"
                                   value="{{ $addon['name'] }}"
                                   data-addon-price="{{ $addon['price'] }}"
                                   onchange="recalcDetailTotal()">
                            <span class="pill-label">
                                {{ $addon['name'] }} &nbsp; +{{ number_format($addon['price'], 0, ',', '.') }}
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

            <label class="section-label" for="note">Catatan</label>
            <input
                type="text"
                id="note"
                name="note"
                class="note-input"
                maxlength="500"
                placeholder="Contoh: tidak pakai bawang..."
            >

            <div class="qty-row">
                <span class="section-label" style="margin-bottom:0;">Jumlah</span>

                <div class="quantity">
                    <button type="button" onclick="changeQuantity(-1)">−</button>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="1"
                        min="1"
                        max="{{ max(1, (int) $menu->stock) }}"
                        readonly
                    >
                    <button type="button" onclick="changeQuantity(1)">+</button>
                </div>
            </div>

            <button
                type="submit"
                id="addToCartBtn"
                class="add-button"
                {{ !$isAvailable ? 'disabled' : '' }}
            >
                @if($isAvailable)
                    Tambah ke Keranjang (<span id="detailBtnTotal">Rp. {{ number_format($menu->price, 0, ',', '.') }}</span>)
                @else
                    Menu Tidak Tersedia
                @endif
            </button>
        </form>
    </main>

</div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

<script>
    const basePrice = {{ (float) $menu->price }};

    function recalcDetailTotal() {
        const qtyInput = document.getElementById('quantity');
        const totalSpan = document.getElementById('detailBtnTotal');
        if (!qtyInput || !totalSpan) return;

        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
        let addonTotal = 0;
        document.querySelectorAll('input[name="addons[]"]:checked').forEach(cb => {
            addonTotal += parseFloat(cb.getAttribute('data-addon-price') || '0');
        });

        const grand = (basePrice + addonTotal) * qty;
        totalSpan.textContent = 'Rp. ' + Math.round(grand).toLocaleString('id-ID');
    }

    function changeQuantity(change) {
        const input = document.getElementById('quantity');
        const min = 1;
        const max = Number(input.max) || 100;
        let value = Number(input.value) + change;

        if (value < min) value = min;
        if (value > max) value = max;

        input.value = value;
        recalcDetailTotal();
    }
</script>

</body>
</html>
