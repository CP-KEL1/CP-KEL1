@php
    $navQrCode = $qrCode ?? 'MEJA-01';
    $currentTab = $activeTab ?? 'home';
    $navCartCount = (int) ($cartCount ?? 0);
@endphp

<style>
    .kk-bottom-nav {
        height: 64px;
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 430px;
        background: rgba(255, 253, 251, 0.95);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-top: 1px solid #ede2da;
        box-shadow: 0 -6px 20px rgba(48, 22, 8, 0.08);
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding: 0 6px;
        z-index: 50;
    }

    .kk-bottom-item {
        color: #8c7262;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 25%;
        height: 100%;
        gap: 3px;
        position: relative;
        font-family: 'Poppins', Arial, sans-serif;
        transition: color 0.16s ease;
    }

    .kk-bottom-icon-wrap {
        position: relative;
        width: 42px;
        height: 28px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.18s ease, transform 0.16s ease;
    }

    .kk-bottom-icon-wrap svg {
        width: 20px;
        height: 20px;
    }

    .kk-bottom-item small {
        font-size: 9.5px;
        font-weight: 500;
        line-height: 1;
    }

    .kk-bottom-item.active {
        color: #3d1d0b;
    }

    .kk-bottom-item.active .kk-bottom-icon-wrap {
        background: #fff0e6;
        color: #5c3117;
        transform: translateY(-1px);
    }

    .kk-bottom-item.active small {
        font-weight: 700;
        color: #3d1d0b;
    }

    .kk-bottom-badge {
        position: absolute;
        top: 0;
        right: 2px;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 999px;
        background: #e53935;
        color: #ffffff;
        font-size: 9px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        box-shadow: 0 2px 6px rgba(229, 57, 53, 0.35);
    }
</style>

<nav class="kk-bottom-nav" aria-label="Navigasi Pelanggan">
    <a class="kk-bottom-item {{ $currentTab === 'home' ? 'active' : '' }}"
       href="{{ route('catalog.index', ['meja' => $navQrCode]) }}"
       title="Beranda Katalog">
        <span class="kk-bottom-icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10.5 12 3l9 7.5"/>
                <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"/>
                <path d="M9 21v-6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v6"/>
            </svg>
        </span>
        <small>Home</small>
    </a>

    <a class="kk-bottom-item {{ $currentTab === 'menu' ? 'active' : '' }}"
       href="{{ route('customer.menu.index', ['qr_code' => $navQrCode]) }}"
       title="Daftar Menu">
        <span class="kk-bottom-icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
        </span>
        <small>Menu</small>
    </a>

    <a class="kk-bottom-item {{ $currentTab === 'ai' ? 'active' : '' }}"
       href="{{ route('customer.ai.index', ['qr_code' => $navQrCode]) }}"
       title="Karo Asisten AI">
        <span class="kk-bottom-icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3l1.9 5.3a2 2 0 0 0 1.2 1.2L20.5 11.4l-5.4 1.9a2 2 0 0 0-1.2 1.2L12 19.8l-1.9-5.3a2 2 0 0 0-1.2-1.2L3.5 11.4l5.4-1.9a2 2 0 0 0 1.2-1.2L12 3Z"/>
            </svg>
        </span>
        <small>AI Menu</small>
    </a>

    <a class="kk-bottom-item {{ $currentTab === 'cart' ? 'active' : '' }}"
       href="{{ route('customer.cart.index', ['qr_code' => $navQrCode]) }}"
       title="Keranjang">
        <span class="kk-bottom-icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 7h12l1 13H5L6 7Z"/>
                <path d="M9 7a3 3 0 0 1 6 0"/>
            </svg>
            <span class="kk-bottom-badge" id="kkBottomCartBadge" style="{{ $navCartCount > 0 ? '' : 'display:none;' }}">
                {{ $navCartCount }}
            </span>
        </span>
        <small>Keranjang</small>
    </a>
</nav>
