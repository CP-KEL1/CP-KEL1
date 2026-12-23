<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu - KEDAI KARO</title>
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
        .header h2 {
            font-size: 17px;
            font-weight: 600;
        }
        .filter-area {
            padding: 12px 15px 6px;
        }
        .search-box {
            height: 38px;
            border: 1px solid #E6DDDD;
            border-radius: 9px;
            display: flex;
            align-items: center;
            padding: 0 12px;
            margin-bottom: 10px;
        }
        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 12px;
            font-family: inherit;
            color: #401B01;
        }
        .cat-pills {
            display: flex;
            gap: 7px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 6px;
        }
        .cat-pills::-webkit-scrollbar { display: none; }
        .cat-pill {
            padding: 6px 13px;
            border-radius: 999px;
            background: #EDE4E0;
            color: #401B01;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .cat-pill.active {
            background: #897070;
            color: #FFFFFF;
            font-weight: 600;
        }
        .menu-list {
            padding: 8px 15px 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .menu-row {
            display: flex;
            align-items: stretch;
            gap: 12px;
            padding: 10px;
            border: 1px solid #EDE4E0;
            border-radius: 12px;
            background: #FFFFFF;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }
        .menu-row.is-unavailable {
            opacity: 0.65;
            background: #FAF8F7;
        }
        .menu-thumb {
            width: 78px;
            height: 78px;
            border-radius: 10px;
            background: #EDE4E0;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }
        .menu-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .menu-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .menu-title-link {
            text-decoration: none;
            color: #401B01;
        }
        .menu-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 3px;
        }
        .menu-desc {
            font-size: 10px;
            color: #897070;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 6px;
        }
        .menu-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .menu-price {
            font-size: 12px;
            font-weight: 700;
            color: #401B01;
        }
        .plus-btn {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            border: 1px solid #897070;
            background: #FFFFFF;
            color: #401B01;
            font-size: 17px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
        }
        .plus-btn:hover {
            background: #897070;
            color: #FFFFFF;
        }
        .status-habis {
            font-size: 9px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 999px;
            background: #FCE5E5;
            color: #F03737;
        }
        .empty {
            text-align: center;
            padding: 40px 16px;
            color: #897070;
            font-size: 12px;
        }
        .alert-msg {
            margin: 10px 15px 0;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 12px;
            background: #e8f5e9;
            color: #216b38;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>
<body>

<div class="app">
    <header class="header">
        <div class="header-left">
            <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Menu</h2>
        </div>

        <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
            🔔
            <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                {{ ($customerPriceUpdates ?? collect())->count() }}
            </span>
        </button>
    </header>

    @if(session('success'))
        <div class="alert-msg">{{ session('success') }}</div>
    @endif

    <div class="filter-area">
        <div class="search-box">
            <input type="text" id="listSearchInput" placeholder="Cari menu makanan atau minuman..." autocomplete="off">
            <span>⌕</span>
        </div>

        <div class="cat-pills">
            <button type="button" class="cat-pill active" onclick="filterListCategory('', this)">Semua</button>
            @foreach($categories as $category)
                <button type="button"
                        class="cat-pill"
                        onclick="filterListCategory('{{ strtolower($category->name) }}', this)">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    <main class="menu-list" id="menuListContainer">
        @forelse($menus as $menu)
            @php
                $isAvailable = $menu->availability_status === 'Tersedia' && $menu->stock > 0;
            @endphp

            <article class="menu-row {{ $isAvailable ? '' : 'is-unavailable' }}"
                     data-name="{{ strtolower($menu->name) }}"
                     data-category="{{ strtolower($menu->category->name ?? '') }}">
                <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                   class="menu-thumb">
                    @if($menu->image_path)
                        <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}">
                    @else
                        <span>🍽️</span>
                    @endif
                </a>

                <div class="menu-body">
                    <div>
                        <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                           class="menu-title-link">
                            <div class="menu-name">{{ $menu->name }}</div>
                        </a>
                        <p class="menu-desc">{{ $menu->description ?: 'Hidangan spesial KEDAI KARO.' }}</p>
                    </div>

                    <div class="menu-footer">
                        <div class="menu-price" data-menu-price-id="{{ $menu->id }}">
                            @if($menu->hasRecentPriceUpdate())
                                <span class="kk-cust-old-price">Rp {{ number_format($menu->previous_price, 0, ',', '.') }}</span>
                            @endif
                            Rp. {{ number_format($menu->price, 0, ',', '.') }}
                        </div>

                        @if($isAvailable)
                            <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                               class="plus-btn"
                               title="Pilih varian & tambah">+</a>
                        @else
                            <span class="status-habis">Habis / Tidak Tersedia</span>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="empty">Belum ada menu yang terdaftar.</div>
        @endforelse
    </main>

    @include('customer.partials.bottom-nav', [
        'qrCode' => $table->qr_code,
        'activeTab' => 'menu',
        'cartCount' => $cartCount ?? 0,
    ])
</div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

<script>
    let listSelectedCat = '';

    function filterListCategory(cat, btn) {
        listSelectedCat = cat;
        document.querySelectorAll('.cat-pill').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyListFilter();
    }

    function applyListFilter() {
        const keyword = (document.getElementById('listSearchInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('#menuListContainer .menu-row').forEach(row => {
            const name = row.dataset.name || '';
            const cat = row.dataset.category || '';
            const ok = name.includes(keyword) && (!listSelectedCat || cat === listSelectedCat);
            row.style.display = ok ? 'flex' : 'none';
        });
    }

    document.getElementById('listSearchInput')?.addEventListener('input', applyListFilter);
</script>

</body>
</html>
