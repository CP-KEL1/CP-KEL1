<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - KEDAI KARO</title>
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
        .container {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: auto;
            background: #FFFFFF;
            padding-bottom: 84px;
        }
        .header {
            height: 56px;
            background: #9B8989;
            color: #FFFFFF;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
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
            font-size: 17px;
            font-weight: 600;
        }
        .content {
            padding: 14px 16px 18px;
        }
        .alert {
            padding: 10px 12px;
            border-radius: 9px;
            margin-bottom: 12px;
            font-size: 12px;
            line-height: 1.5;
        }
        .success { background: #e8f5e9; color: #28623b; }
        .error { background: #FCE5E5; color: #F03737; }
        .validation {
            background: #fff3cd;
            color: #856404;
            padding: 10px 12px;
            border-radius: 9px;
            margin-bottom: 12px;
            font-size: 12px;
        }
        .cart-item {
            border-bottom: 1px solid #EDE4E0;
            padding: 12px 0;
        }
        .item-row {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }
        .item-image {
            width: 68px;
            height: 68px;
            object-fit: cover;
            border-radius: 10px;
            background: #EDE4E0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
        .item-info {
            flex: 1;
            min-width: 0;
        }
        .item-info h3 {
            font-size: 13px;
            font-weight: 700;
            color: #401B01;
            margin-bottom: 2px;
        }
        .price {
            font-size: 12px;
            font-weight: 600;
            color: #897070;
            margin-bottom: 5px;
        }
        .meta-tags {
            font-size: 10px;
            color: #897070;
            margin-bottom: 5px;
        }
        .note-chip {
            display: inline-block;
            background: #FCE5E5;
            color: #F03737;
            font-size: 9px;
            font-weight: 500;
            padding: 3px 9px;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }
        .qty-controls {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            flex-shrink: 0;
        }
        .stepper {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .qty-btn {
            width: 24px;
            height: 24px;
            border: 1px solid #E6DDDD;
            border-radius: 6px;
            background: #FFFFFF;
            color: #401B01;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .qty-num {
            font-size: 12px;
            font-weight: 700;
            min-width: 16px;
            text-align: center;
        }
        .del-link {
            border: none;
            background: none;
            color: #F03737;
            font-size: 10px;
            cursor: pointer;
            text-decoration: underline;
        }
        .note-editor {
            display: none;
            margin-top: 8px;
            background: #FAF6F4;
            padding: 8px;
            border-radius: 8px;
        }
        .note-editor.open { display: block; }
        .note-editor input {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #E6DDDD;
            border-radius: 6px;
            font-size: 11px;
            font-family: inherit;
            margin-bottom: 6px;
        }
        .note-save-btn {
            border: none;
            background: #897070;
            color: #FFFFFF;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 10px;
            cursor: pointer;
        }
        .unavailable {
            color: #F03737;
            background: #FCE5E5;
            padding: 3px 7px;
            border-radius: 6px;
            display: inline-block;
            font-size: 10px;
            margin-top: 4px;
        }

        /* REKOMENDASI MENU PENDAMPING (F14) */
        .rec-section {
            margin-top: 16px;
        }
        .rec-title {
            font-size: 12px;
            font-weight: 700;
            color: #401B01;
            margin-bottom: 3px;
        }
        .rec-sub {
            font-size: 9px;
            color: #897070;
            margin-bottom: 10px;
        }
        .rec-strip {
            display: flex;
            gap: 9px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 6px;
        }
        .rec-strip::-webkit-scrollbar { display: none; }
        .rec-card {
            flex: 0 0 98px;
            width: 98px;
            border: 1px solid #EDE4E0;
            border-radius: 10px;
            padding: 6px;
            background: #FFFFFF;
        }
        .rec-photo {
            width: 100%;
            height: 60px;
            border-radius: 7px;
            background: #EDE4E0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .rec-photo img { width: 100%; height: 100%; object-fit: cover; }
        .rec-name {
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
        }
        .rec-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
        }
        .rec-price {
            font-size: 9px;
            font-weight: 700;
            color: #897070;
        }
        .rec-plus {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            border: 1px solid #897070;
            background: #FFFFFF;
            color: #401B01;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        /* RINGKASAN PESANAN */
        .summary {
            margin-top: 16px;
            padding: 14px;
            border: 1px solid #EDE4E0;
            border-radius: 12px;
            background: #FFFFFF;
        }
        .summary h3 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #401B01;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 7px;
            font-size: 11px;
            color: #897070;
        }
        .summary-total {
            border-top: 1px solid #EDE4E0;
            padding-top: 10px;
            margin-top: 8px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 700;
            color: #401B01;
        }
        .summary-total .red-total {
            color: #F03737;
        }
        .checkout-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            border: none;
            background: #F03737;
            color: #FFFFFF;
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 14px;
            text-decoration: none;
            cursor: pointer;
        }
        .checkout-cta.disabled {
            background: #c7bdbb;
            pointer-events: none;
        }

        .empty {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-icon { font-size: 52px; margin-bottom: 12px; }
        .empty h3 { font-size: 16px; margin-bottom: 8px; }
        .empty p { color: #897070; font-size: 12px; margin-bottom: 18px; }
        .back-menu {
            display: inline-block;
            background: #897070;
            color: #FFFFFF;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>

<body>

@php
    $menuCollection = $menus->keyBy('id');
    $hasUnavailableItems = count($unavailableMenuIds) > 0;
    $hasItems = count($cart) > 0;
@endphp

<div class="container"
     data-cart-page="true"
     data-cart-menu-ids="{{ implode(',', array_keys($cart)) }}">

    <header class="header">
        <div class="header-left">
            <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Keranjang</h2>
        </div>

        <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
            🔔
            <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                {{ ($customerPriceUpdates ?? collect())->count() }}
            </span>
        </button>
    </header>

    <main class="content">

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="kk-cust-live-cart-alert" id="kkCustLiveCartAlert">
            <strong>🏷️ Owner baru saja memperbarui harga menu di keranjangmu!</strong>
            <div style="margin-top:6px;">
                <button type="button"
                        onclick="window.location.reload()"
                        style="border:none;background:#856404;color:#fff;padding:5px 10px;border-radius:6px;font-size:11px;cursor:pointer;">
                    Muat Ulang Keranjang
                </button>
            </div>
        </div>

        @if(!empty($priceChanges))
            <div class="validation">
                <strong>🏷️ Pemberitahuan Update Harga dari Owner:</strong>
                @foreach($priceChanges as $change)
                    <div style="margin-top:4px;">
                        • <strong>{{ $change['menu_name'] }}</strong>:
                        <span style="text-decoration:line-through;">Rp {{ number_format($change['old_price'], 0, ',', '.') }}</span>
                        &rarr;
                        <strong>Rp {{ number_format($change['new_price'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
        @endif

        @if($errors->any())
            <div class="validation">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if($hasItems)

            @foreach($cart as $menuId => $item)
                @php
                    $menu = $menuCollection->get((int) $menuId);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $addonPrice = (float) ($item['addon_price'] ?? 0);
                    $isUnavailable = in_array($menuId, $unavailableMenuIds) || !$menu;
                    $unitPrice = $menu ? ((float) $menu->price + $addonPrice) : 0;
                @endphp

                <div class="cart-item">
                    <div class="item-row">
                        @if($menu && $menu->image_path)
                            <img src="{{ asset('storage/' . $menu->image_path) }}" class="item-image" alt="{{ $menu->name }}">
                        @else
                            <div class="item-image">🍽️</div>
                        @endif

                        <div class="item-info">
                            <h3>{{ $menu ? $menu->name : 'Menu tidak tersedia' }}</h3>

                            @if($menu)
                                <div class="price" data-menu-price-id="{{ $menu->id }}" data-price-style="plain">
                                    @if(isset($priceChanges[$menu->id]))
                                        <span class="kk-cust-old-price">
                                            Rp {{ number_format($priceChanges[$menu->id]['old_price'], 0, ',', '.') }}
                                        </span>
                                    @elseif($menu->hasRecentPriceUpdate())
                                        <span class="kk-cust-old-price">
                                            Rp {{ number_format($menu->previous_price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                    Rp. {{ number_format($unitPrice, 0, ',', '.') }}
                                </div>

                                @if(!empty($item['variant']) || !empty($item['addons']))
                                    <div class="meta-tags">
                                        @if(!empty($item['variant']))
                                            <span>{{ $item['variant'] }}</span>
                                        @endif
                                        @if(!empty($item['addons']))
                                            <span>{{ !empty($item['variant']) ? '• ' : '' }}+ {{ implode(', ', $item['addons']) }}</span>
                                        @endif
                                    </div>
                                @endif

                                @if(!$isUnavailable)
                                    <button type="button" class="note-chip" onclick="toggleNoteEditor({{ $menu->id }})">
                                        {{ !empty($item['note']) ? 'Catatan: ' . $item['note'] : 'Tambah catatan' }}
                                    </button>
                                @endif
                            @endif

                            @if($isUnavailable)
                                <span class="unavailable">Menu atau stok tidak tersedia</span>
                            @endif
                        </div>

                        <div class="qty-controls">
                            @if($menu && !$isUnavailable)
                                <div class="stepper">
                                    @if($quantity > 1)
                                        <form action="{{ route('customer.cart.update', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="quantity" value="{{ $quantity - 1 }}">
                                            <button type="submit" class="qty-btn">−</button>
                                        </form>
                                    @else
                                        <form action="{{ route('customer.cart.destroy', ['qr_code' => $table->qr_code, 'menu' => $menuId]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="qty-btn" title="Hapus item">−</button>
                                        </form>
                                    @endif

                                    <span class="qty-num">{{ $quantity }}</span>

                                    <form action="{{ route('customer.cart.update', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="quantity" value="{{ min(100, $quantity + 1) }}">
                                        <button type="submit" class="qty-btn" {{ $quantity >= $menu->stock ? 'disabled' : '' }}>+</button>
                                    </form>
                                </div>
                            @endif

                            <form action="{{ route('customer.cart.destroy', ['qr_code' => $table->qr_code, 'menu' => $menuId]) }}"
                                  method="POST"
                                  data-confirm="Hapus menu ini dari keranjang belanja Anda?"
                                  data-confirm-title="Hapus dari Keranjang?"
                                  data-confirm-ok="Ya, Hapus"
                                  data-confirm-variant="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="del-link">Hapus</button>
                            </form>
                        </div>
                    </div>

                    @if($menu && !$isUnavailable)
                        <form action="{{ route('customer.cart.update', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                              method="POST"
                              class="note-editor"
                              id="noteEditor-{{ $menu->id }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="quantity" value="{{ $quantity }}">
                            <input type="text" name="note" maxlength="500" value="{{ $item['note'] ?? '' }}" placeholder="Tulis catatan khusus...">
                            <button type="submit" class="note-save-btn">Simpan Catatan</button>
                        </form>
                    @endif
                </div>
            @endforeach

            @if($hasUnavailableItems)
                <div class="alert error" style="margin-top:10px;">
                    Ada menu yang tidak tersedia atau stoknya tidak cukup. Silakan hapus menu tersebut sebelum melanjutkan.
                </div>
            @endif

            @if(isset($recommendedMenus) && $recommendedMenus->isNotEmpty())
                <section class="rec-section">
                    <div class="rec-title">Menu yang mungkin anda suka</div>
                    <div class="rec-sub">{{ $recommendationNote ?? 'Rekomendasi AI Kedai Karo' }}</div>

                    <div class="rec-strip">
                        @foreach($recommendedMenus as $rec)
                            <div class="rec-card">
                                <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $rec->id]) }}"
                                   class="rec-photo">
                                    @if($rec->image_path)
                                        <img src="{{ asset('storage/' . $rec->image_path) }}" alt="{{ $rec->name }}">
                                    @else
                                        <span>🍽️</span>
                                    @endif
                                </a>
                                <div class="rec-name">{{ $rec->name }}</div>
                                <div class="rec-foot">
                                    <span class="rec-price">Rp {{ number_format($rec->price, 0, ',', '.') }}</span>
                                    <form action="{{ route('customer.cart.store', ['qr_code' => $table->qr_code]) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $rec->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="stay" value="1">
                                        <button type="submit" class="rec-plus" title="Tambah">+</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="summary">
                <h3>Ringkasan Pesanan</h3>

                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp. {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="summary-row">
                    <span>Pajak (10%):</span>
                    <span>Rp. {{ number_format($tax, 0, ',', '.') }}</span>
                </div>

                <div class="summary-row summary-total">
                    <span>Total:</span>
                    <span class="red-total">Rp. {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </section>

            <a href="{{ route('customer.checkout.confirm', ['qr_code' => $table->qr_code]) }}"
               class="checkout-cta {{ $hasUnavailableItems || $total <= 0 ? 'disabled' : '' }}">
                <span>Lanjut ke konfirmasi pesanan</span>
                <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
            </a>

        @else
            <div class="empty">
                <div class="empty-icon">🛒</div>
                <h3>Keranjang Masih Kosong</h3>
                <p>Kamu belum menambahkan menu apa pun. Yuk, pilih menu favoritmu!</p>
                <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="back-menu">
                    Lihat Menu
                </a>
            </div>
        @endif

    </main>

    @include('customer.partials.bottom-nav', [
        'qrCode' => $table->qr_code,
        'activeTab' => 'cart',
        'cartCount' => $cartCount ?? 0,
    ])

</div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])
@include('partials.confirm-dialog')

<script>
    function toggleNoteEditor(menuId) {
        const el = document.getElementById('noteEditor-' + menuId);
        if (el) el.classList.toggle('open');
    }
</script>

</body>
</html>
