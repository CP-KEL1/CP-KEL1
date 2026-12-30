<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - KEDAI KARO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Petemoss&family=Poppins:wght@400;500;600;700&family=Romanesco&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #eeeeec;
            font-family: 'Poppins', Arial, sans-serif;
            color: #401B01;
        }

        .app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: auto;
            background: #FFFFFF;
            padding-bottom: 78px;
            overflow: hidden;
            position: relative;
        }

        /* HEADER */
        .header {
            height: 56px;
            background: #9B8989;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: #FFFFFF;
        }

        .header h2 {
            font-family: 'Romanesco', Georgia, serif;
            font-size: 27px;
            font-weight: normal;
            letter-spacing: 0.4px;
        }

        .menu-icon {
            position: absolute;
            left: 14px;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: #FFFFFF;
            padding: 0;
        }

        .header-bell-pos {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
        }

        /* SEARCH */
        .search-area {
            padding: 11px 15px 6px;
        }

        .search-box {
            height: 36px;
            border: 1px solid #dedede;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 12px;
            background: #FFFFFF;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 12px;
            font-family: inherit;
            color: #401B01;
        }

        .search-box span {
            font-size: 17px;
            color: #401B01;
        }

        .price-banner {
            margin: 6px 15px 10px;
            padding: 9px 12px;
            background: #EDE4E0;
            border: 1px solid #e0d1ca;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 10px;
            color: #401B01;
        }

        .price-banner-btn {
            border: none;
            background: #897070;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            white-space: nowrap;
        }

        /* CATEGORY */
        .categories {
            display: flex;
            gap: 8px;
            padding: 4px 15px 10px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .categories::-webkit-scrollbar,
        .menu-list::-webkit-scrollbar {
            display: none;
        }

        .category-item {
            min-width: 54px;
            text-align: center;
            color: #401B01;
            text-decoration: none;
            cursor: pointer;
            border: none;
            background: transparent;
            font-family: inherit;
        }

        .category-image {
            height: 51px;
            width: 54px;
            border: 1px solid #e7dddd;
            border-radius: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            background: #FFFFFF;
            margin-bottom: 3px;
        }

        .category-item small {
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .category-item.active .category-image {
            border: 2px solid #9B8989;
            background: #EDE4E0;
        }

        /* CAROUSEL */
        .carousel {
            height: 146px;
            position: relative;
            overflow: hidden;
            background: #d8c4ad;
        }

        .carousel-track {
            display: flex;
            height: 100%;
            transition: transform .5s ease;
        }

        .carousel-slide {
            min-width: 100%;
            height: 100%;
            position: relative;
        }

        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .carousel-dots {
            position: absolute;
            bottom: 7px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .carousel-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            border: none;
            background: #ffffff99;
            cursor: pointer;
        }

        .carousel-dot.active {
            background: white;
            width: 17px;
            border-radius: 8px;
        }

        /* SECTION */
        .section {
            padding: 13px 0 0;
        }

        .section-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px 9px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #401B01;
        }

        .section-title .symbol {
            font-size: 18px;
        }

        .see-all-link {
            font-size: 10px;
            font-weight: 600;
            color: #897070;
            text-decoration: none;
        }

        /* MENU CARDS */
        .menu-list {
            display: flex;
            gap: 9px;
            overflow-x: auto;
            padding: 0 15px 9px;
            scrollbar-width: none;
        }

        .menu-card {
            flex: 0 0 112px;
            width: 112px;
            min-height: 124px;
            border: 1px solid #eadfda;
            border-radius: 10px;
            padding: 6px;
            background: #FFFFFF;
            position: relative;
        }

        .menu-link {
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        .menu-photo {
            width: 100%;
            height: 67px;
            border-radius: 7px;
            overflow: hidden;
            background: #EDE4E0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .menu-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            font-size: 32px;
        }

        .popular-label {
            position: absolute;
            top: 6px;
            left: 6px;
            z-index: 2;
            background: #ff8b28;
            color: white;
            font-size: 7px;
            font-weight: 600;
            padding: 3px 7px;
            border-radius: 5px 0 6px 0;
        }

        .promo-label {
            background: #F03737;
        }

        .menu-name {
            font-size: 10px;
            font-weight: 700;
            margin: 5px 2px 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #401B01;
        }

        .menu-description {
            font-size: 7px;
            line-height: 1.4;
            color: #897070;
            height: 20px;
            overflow: hidden;
            margin: 0 2px;
        }

        .menu-price {
            font-size: 9px;
            font-weight: 700;
            margin: 4px 2px 2px;
            color: #401B01;
        }

        .popular-section .menu-card {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .all-menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            padding: 0 15px 12px;
        }

        .all-menu-grid .menu-card {
            width: 100%;
            flex: none;
        }

        .promo-placeholder {
            margin: 0 15px 12px;
            padding: 13px;
            border: 1px dashed #d8c8bc;
            border-radius: 10px;
            text-align: center;
            color: #897070;
            font-size: 11px;
            background: #FAF6F4;
        }

        .empty-menu {
            padding: 15px;
            color: #897070;
            font-size: 11px;
        }

        .no-result {
            display: none;
            padding: 12px 15px;
            font-size: 11px;
            color: #897070;
        }

        .drawer-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1700;
            justify-content: center;
        }

        .drawer-overlay.open {
            display: flex;
        }

        .drawer-shell {
            width: 100%;
            max-width: 430px;
            display: flex;
        }

        .drawer-panel {
            width: 275px;
            max-width: 82%;
            background: #FFFFFF;
            height: 100%;
            padding: 18px 16px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #eee4de;
            padding-bottom: 10px;
        }

        .drawer-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            color: #401B01;
            background: #EDE4E0;
            font-size: 12px;
            font-weight: 600;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }

        .drawer-info {
            font-size: 11px;
            color: #897070;
            line-height: 1.6;
            background: #FAF6F4;
            border: 1px solid #eee4de;
            border-radius: 8px;
            padding: 10px;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>

<body>

@php
    $qrCode = $table?->qr_code ?? request('meja') ?? 'MEJA-01';

    $categoryIcons = [
        'makanan' => '🍛',
        'ayam' => '🍗',
        'mie' => '🍜',
        'minum' => '🥤',
        'ikan' => '🐟',
        'camilan' => '🍟',
        'cemilan' => '🍟',
        'nasi' => '🍚',
        'default' => '🍽️',
    ];

    $getCategoryIcon = function ($name) use ($categoryIcons) {
        $name = strtolower($name);

        foreach ($categoryIcons as $key => $icon) {
            if ($key !== 'default' && str_contains($name, $key)) {
                return $icon;
            }
        }

        return $categoryIcons['default'];
    };
@endphp

<div class="app">

    <!-- HEADER -->
    <header class="header">
        <button type="button" class="menu-icon" onclick="openCustDrawer()" aria-label="Buka Menu">☰</button>
        <h2>{{ $restaurantSetting?->restaurant_name ?? 'Kedai Karo New' }}</h2>
        <div class="header-bell-pos">
            <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
                🔔
                <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                    {{ ($customerPriceUpdates ?? collect())->count() }}
                </span>
            </button>
        </div>
    </header>

    <!-- INFO MEJA & AI SHORTCUT -->
    <div class="kk-welcome-strip">
        <span class="kk-table-chip">🪑 {{ $table?->table_number ?? 'Kedai Karo' }}</span>
        <a href="{{ route('customer.ai.index', ['qr_code' => $qrCode]) }}" class="kk-ai-chip">✨ Tanya AI Menu</a>
    </div>

    <!-- SEARCH -->
    <div class="search-area">
        <div class="search-box">
            <input
                type="text"
                id="searchMenu"
                placeholder="Cari menu"
                autocomplete="off"
            >
            <span>⌕</span>
        </div>
    </div>

    @if(($customerPriceUpdates ?? collect())->isNotEmpty())
        @php $latestPriceNotif = $customerPriceUpdates->first(); @endphp
        <div class="price-banner">
            <div>
                <strong>🏷️ Update Harga Owner:</strong>
                <span>{{ $latestPriceNotif->message }}</span>
            </div>
            <button type="button" class="price-banner-btn" onclick="openCustomerPriceModal()">
                Lihat
            </button>
        </div>
    @endif

    <!-- CATEGORY -->
    <div class="categories" id="kategori">
        <button type="button" class="category-item active" onclick="filterCategory('')">
            <div class="category-image">🍽️</div>
            <small>Semua</small>
        </button>

        @foreach($categories as $category)
            <button
                type="button"
                class="category-item"
                data-category-button="{{ strtolower($category->name) }}"
                onclick="filterCategory('{{ strtolower($category->name) }}')"
            >
                <div class="category-image">
                    {{ $getCategoryIcon($category->name) }}
                </div>
                <small>{{ $category->name }}</small>
            </button>
        @endforeach
    </div>

    <!-- CAROUSEL -->
    <div class="carousel" id="carousel">
        <div class="carousel-track" id="carouselTrack">
            <div class="carousel-slide">
                <img
                    src="https://images.unsplash.com/photo-1547592180-85f173990554?w=900"
                    alt="Hidangan makanan"
                >
            </div>

            <div class="carousel-slide">
                <img
                    src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=900"
                    alt="Aneka hidangan"
                >
            </div>

            <div class="carousel-slide">
                <img
                    src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=900"
                    alt="Hidangan segar"
                >
            </div>
        </div>

        <div class="carousel-dots" id="carouselDots">
            <button type="button" class="carousel-dot active" onclick="showSlide(0)" aria-label="Slide 1"></button>
            <button type="button" class="carousel-dot" onclick="showSlide(1)" aria-label="Slide 2"></button>
            <button type="button" class="carousel-dot" onclick="showSlide(2)" aria-label="Slide 3"></button>
        </div>
    </div>

    <!-- TERLARIS -->
    <section class="section">
        <div class="section-header-row">
            <div class="section-title">
                <span class="symbol">🔥</span>
                <span>Terlaris</span>
            </div>
            <a href="{{ route('customer.menu.index', ['qr_code' => $qrCode]) }}" class="see-all-link">
                Daftar Menu &rsaquo;
            </a>
        </div>

        <div class="menu-list">
            @forelse($menuTerlaris as $menu)
                <a
                    href="{{ route('customer.menu.detail', [
                        'qr_code' => $qrCode,
                        'menu' => $menu->id
                    ]) }}"
                    class="menu-card menu-link searchable-menu"
                    data-name="{{ strtolower($menu->name) }}"
                    data-category="{{ strtolower($menu->category->name ?? '') }}"
                    data-in-all="{{ in_array($menu->id, $terlarisAllIds ?? [], true) ? '1' : '0' }}"
                >
                    <span class="popular-label">Terlaris</span>

                    <div class="menu-photo">
                        @if($menu->image_path)
                            <img
                                src="{{ asset('storage/' . $menu->image_path) }}"
                                alt="{{ $menu->name }}"
                            >
                        @else
                            <span class="photo-placeholder">🍽️</span>
                        @endif
                    </div>

                    <div class="menu-name">{{ $menu->name }}</div>

                    <div class="menu-description">
                        {{ $menu->description ?? 'Menu pilihan KEDAI KARO.' }}
                    </div>

                    <div class="menu-price" data-menu-price-id="{{ $menu->id }}">
                        @if($menu->hasRecentPriceUpdate())
                            <span class="kk-cust-old-price">Rp {{ number_format($menu->previous_price, 0, ',', '.') }}</span>
                        @endif
                        Rp. {{ number_format($menu->price, 0, ',', '.') }}
                        @if($menu->hasRecentPriceUpdate())
                            <span class="kk-cust-price-badge">Update</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="empty-menu">Belum ada data menu terlaris.</div>
            @endforelse
        </div>
        <div class="no-result">Menu tidak ditemukan.</div>
    </section>

    <!-- POPULER -->
    <section class="section popular-section">
        <div class="section-header-row">
            <div class="section-title">
                <span class="symbol" style="color:#F4C430;">☆</span>
                <span>Sedang Populer</span>
            </div>
        </div>

        <div class="menu-list">
            @forelse($menuPopuler as $menu)
                <a
                    href="{{ route('customer.menu.detail', [
                        'qr_code' => $qrCode,
                        'menu' => $menu->id
                    ]) }}"
                    class="menu-card menu-link searchable-menu"
                    data-name="{{ strtolower($menu->name) }}"
                    data-category="{{ strtolower($menu->category->name ?? '') }}"
                    data-in-all="{{ in_array($menu->id, $populerAllIds ?? [], true) ? '1' : '0' }}"
                >
                    <div class="menu-photo">
                        @if($menu->image_path)
                            <img
                                src="{{ asset('storage/' . $menu->image_path) }}"
                                alt="{{ $menu->name }}"
                            >
                        @else
                            <span class="photo-placeholder">🍽️</span>
                        @endif
                    </div>

                    <div class="menu-name">{{ $menu->name }}</div>

                    <div class="menu-description">
                        {{ $menu->description ?? 'Menu favorit pelanggan KEDAI KARO.' }}
                    </div>

                    <div class="menu-price" data-menu-price-id="{{ $menu->id }}">
                        @if($menu->hasRecentPriceUpdate())
                            <span class="kk-cust-old-price">Rp {{ number_format($menu->previous_price, 0, ',', '.') }}</span>
                        @endif
                        Rp. {{ number_format($menu->price, 0, ',', '.') }}
                        @if($menu->hasRecentPriceUpdate())
                            <span class="kk-cust-price-badge">Update</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="empty-menu">Belum ada data menu populer.</div>
            @endforelse
        </div>
        <div class="no-result">Menu tidak ditemukan.</div>
    </section>

    <!-- PROMO -->
    <section class="section">
        <div class="section-header-row">
            <div class="section-title">
                <span class="symbol">🔥</span>
                <span>Promo</span>
            </div>
        </div>

        @if(isset($promoMenus) && $promoMenus->isNotEmpty())
            <div class="menu-list">
                @foreach($promoMenus as $menu)
                    @php
                        $isRealPriceDrop = $menu->hasRecentPriceUpdate() && (float) $menu->previous_price > (float) $menu->price;
                    @endphp
                    <a
                        href="{{ route('customer.menu.detail', [
                            'qr_code' => $qrCode,
                            'menu' => $menu->id
                        ]) }}"
                        class="menu-card menu-link searchable-menu"
                        data-name="{{ strtolower($menu->name) }}"
                        data-category="{{ strtolower($menu->category->name ?? '') }}"
                        data-in-all="{{ in_array($menu->id, $promoAllIds ?? [], true) ? '1' : '0' }}"
                    >
                        <span class="popular-label promo-label">{{ $isRealPriceDrop ? 'Turun Harga' : 'Promo Hemat' }}</span>

                        <div class="menu-photo">
                            @if($menu->image_path)
                                <img
                                    src="{{ asset('storage/' . $menu->image_path) }}"
                                    alt="{{ $menu->name }}"
                                >
                            @else
                                <span class="photo-placeholder">🏷️</span>
                            @endif
                        </div>

                        <div class="menu-name">{{ $menu->name }}</div>

                        <div class="menu-description">
                            {{ $menu->description ?? 'Promo spesial KEDAI KARO.' }}
                        </div>

                        <div class="menu-price" data-menu-price-id="{{ $menu->id }}">
                            @if($isRealPriceDrop)
                                <span class="kk-cust-old-price">Rp {{ number_format($menu->previous_price, 0, ',', '.') }}</span>
                            @endif
                            Rp. {{ number_format($menu->price, 0, ',', '.') }}
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="no-result">Menu tidak ditemukan.</div>
        @else
            <div class="promo-placeholder">
                Promo menarik KEDAI KARO akan segera hadir.
            </div>
        @endif
    </section>

    <!-- SEMUA MENU -->
    <section class="section">
        <div class="section-header-row">
            <div class="section-title">
                <span class="symbol">📋</span>
                <span>Semua Menu</span>
            </div>
            <a href="{{ route('customer.menu.index', ['qr_code' => $qrCode]) }}" class="see-all-link">
                Lihat semua &rsaquo;
            </a>
        </div>

        <div class="all-menu-grid">
            @forelse($menus as $menu)
                <a
                    href="{{ route('customer.menu.detail', [
                        'qr_code' => $qrCode,
                        'menu' => $menu->id
                    ]) }}"
                    class="menu-card menu-link searchable-menu"
                    data-name="{{ strtolower($menu->name) }}"
                    data-category="{{ strtolower($menu->category->name ?? '') }}"
                >
                    <div class="menu-photo">
                        @if($menu->image_path)
                            <img
                                src="{{ asset('storage/' . $menu->image_path) }}"
                                alt="{{ $menu->name }}"
                            >
                        @else
                            <span class="photo-placeholder">🍽️</span>
                        @endif
                    </div>

                    <div class="menu-name">{{ $menu->name }}</div>

                    <div class="menu-description">
                        {{ $menu->description ?? 'Menu pilihan KEDAI KARO.' }}
                    </div>

                    <div class="menu-price" data-menu-price-id="{{ $menu->id }}">
                        @if($menu->hasRecentPriceUpdate())
                            <span class="kk-cust-old-price">Rp {{ number_format($menu->previous_price, 0, ',', '.') }}</span>
                        @endif
                        Rp. {{ number_format($menu->price, 0, ',', '.') }}
                        @if($menu->hasRecentPriceUpdate())
                            <span class="kk-cust-price-badge">Update</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="empty-menu" style="grid-column:1/-1;">Belum ada menu yang tersedia.</div>
            @endforelse
        </div>
        <div class="no-result">Menu tidak ditemukan.</div>
    </section>

    @include('customer.partials.bottom-nav', [
        'qrCode' => $qrCode,
        'activeTab' => 'home',
        'cartCount' => $cartCount ?? 0,
    ])

</div>

<!-- DRAWER MENU CUSTOMER -->
<div class="drawer-overlay" id="custDrawerOverlay" onclick="if(event.target===this) closeCustDrawer()">
    <div class="drawer-shell" onclick="if(event.target===this) closeCustDrawer()">
        <div class="drawer-panel">
            <div class="drawer-header">
                <strong>{{ $restaurantSetting?->restaurant_name ?? 'KEDAI KARO' }}</strong>
                <button type="button" onclick="closeCustDrawer()" style="border:none;background:none;font-size:20px;cursor:pointer;color:#401B01;">&times;</button>
            </div>

            <div class="drawer-info">
                <div><strong>Meja:</strong> {{ $table?->table_number ?? $qrCode }}</div>
                @if($restaurantSetting?->address)
                    <div><strong>Alamat:</strong> {{ $restaurantSetting->address }}</div>
                @endif
                @if($restaurantSetting?->phone)
                    <div><strong>Telepon:</strong> {{ $restaurantSetting->phone }}</div>
                @endif
                @if($restaurantSetting?->opening_time && $restaurantSetting?->closing_time)
                    <div><strong>Jam Buka:</strong> {{ substr($restaurantSetting->opening_time, 0, 5) }} - {{ substr($restaurantSetting->closing_time, 0, 5) }}</div>
                @endif
            </div>

            <button type="button" class="drawer-link" onclick="closeCustDrawer(); openCustomerPriceModal();">
                🔔 Update Harga dari Owner
            </button>

            <a href="{{ route('customer.menu.index', ['qr_code' => $qrCode]) }}" class="drawer-link">
                📋 Daftar Menu Lengkap
            </a>

            <a href="{{ route('customer.ai.index', ['qr_code' => $qrCode]) }}" class="drawer-link">
                ✧ Karo Asisten (Rekomendasi AI)
            </a>

            <a href="{{ route('customer.cart.index', ['qr_code' => $qrCode]) }}" class="drawer-link">
                🛒 Keranjang Saya
            </a>

            <a href="{{ route('customer.orders.track', ['qr_code' => $qrCode]) }}" class="drawer-link">
                📦 Lacak Status Pesanan
            </a>
        </div>
    </div>
</div>

@include('partials.customer-price-sync', ['qrCode' => $qrCode])

<script>
    function openCustDrawer() {
        const el = document.getElementById('custDrawerOverlay');
        if (el) el.classList.add('open');
    }

    function closeCustDrawer() {
        const el = document.getElementById('custDrawerOverlay');
        if (el) el.classList.remove('open');
    }

    // CAROUSEL
    let currentSlide = 0;

    const track = document.getElementById('carouselTrack');
    const dots = document.querySelectorAll('.carousel-dot');
    const totalSlides = dots.length;

    function showSlide(index) {
        currentSlide = (index + totalSlides) % totalSlides;

        track.style.transform = `translateX(-${currentSlide * 100}%)`;

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentSlide);
        });
    }

    setInterval(() => {
        showSlide(currentSlide + 1);
    }, 3500);

    // SWIPE CAROUSEL
    let touchStartX = 0;

    document.getElementById('carousel').addEventListener('touchstart', function(e) {
        touchStartX = e.touches[0].clientX;
    });

    document.getElementById('carousel').addEventListener('touchend', function(e) {
        const touchEndX = e.changedTouches[0].clientX;
        const difference = touchStartX - touchEndX;

        if (difference > 40) {
            showSlide(currentSlide + 1);
        } else if (difference < -40) {
            showSlide(currentSlide - 1);
        }
    });

    // SEARCH DAN FILTER KATEGORI
    let selectedCategory = '';

    function applyMenuFilter() {
        const keyword = document.getElementById('searchMenu').value
            .trim()
            .toLowerCase();

        document.querySelectorAll('.searchable-menu').forEach(card => {
            const name = card.dataset.name || '';
            const category = card.dataset.category || '';

            const matchesName = name.includes(keyword);
            const matchesCategory = !selectedCategory ||
                category.includes(selectedCategory);
            const matchesAllScope = !card.hasAttribute('data-in-all') ||
                selectedCategory !== '' ||
                keyword !== '' ||
                card.dataset.inAll === '1';

            card.style.display =
                matchesName && matchesCategory && matchesAllScope ? '' : 'none';
        });

        document.querySelectorAll('.section').forEach(section => {
            const cards = section.querySelectorAll('.searchable-menu');
            const message = section.querySelector('.no-result');

            if (message && cards.length > 0) {
                const visibleCards = [...cards].some(card =>
                    card.style.display !== 'none'
                );

                message.style.display = visibleCards ? 'none' : 'block';
            }
        });
    }

    document.getElementById('searchMenu').addEventListener('input', applyMenuFilter);

    function filterCategory(category) {
        selectedCategory = (category || '').toLowerCase();

        document.querySelectorAll('.category-item').forEach(button => {
            const buttonCategory = button.dataset.categoryButton || '';
            button.classList.toggle(
                'active',
                buttonCategory === selectedCategory
            );
        });

        applyMenuFilter();
    }

    // Terapkan filter awal agar tab "Semua" menampilkan maksimal 6 kartu per bagian horizontal
    applyMenuFilter();
</script>

</body>
</html>
