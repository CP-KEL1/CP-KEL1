@php
    $activeMenu = $active ?? '';
@endphp

<aside class="sidebar no-print">

    <div class="logo">
        <img
            src="{{ asset('images/logo kedai karo.png') }}"
            alt="Logo Kedai Karo"
        >
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('dashboard.owner') }}"
           class="menu-item {{ $activeMenu === 'dashboard' ? 'active' : '' }}">
            <span class="menu-icon">📊</span>
            <span class="menu-label-text">Dashboard</span>
        </a>

        <a href="{{ route('menus.index') }}"
           class="menu-item {{ $activeMenu === 'menus' ? 'active' : '' }}">
            <span class="menu-icon">🍽️</span>
            <span class="menu-label-text">Kelola Menu &amp; Harga</span>
        </a>

        <a href="{{ route('categories.index') }}"
           class="menu-item {{ $activeMenu === 'categories' ? 'active' : '' }}">
            <span class="menu-icon">📂</span>
            <span class="menu-label-text">Kelola Kategori</span>
        </a>

        <a href="{{ route('stock.index') }}"
           class="menu-item {{ $activeMenu === 'stock' ? 'active' : '' }}">
            <span class="menu-icon">📦</span>
            <span class="menu-label-text">Kelola Stok</span>
        </a>

        <a href="{{ route('tables.index') }}"
           class="menu-item {{ $activeMenu === 'tables' ? 'active' : '' }}">
            <span class="menu-icon">📱</span>
            <span class="menu-label-text">Kelola QR Meja</span>
        </a>

        <hr class="menu-divider">

        <a href="{{ route('reports.index') }}"
           class="menu-item {{ $activeMenu === 'reports' ? 'active' : '' }}">
            <span class="menu-icon">📋</span>
            <span class="menu-label-text">Laporan</span>
        </a>

        <a href="{{ route('owner.notifications.index') }}"
           class="menu-item {{ $activeMenu === 'notifications' ? 'active' : '' }}">
            <span class="menu-icon">🔔</span>
            <span class="menu-label-text">Notifikasi</span>
            @if(($ownerUnreadNotificationsCount ?? 0) > 0)
                <span class="kk-sidebar-notif-badge">{{ $ownerUnreadNotificationsCount }}</span>
            @endif
        </a>

        <hr class="menu-divider">

        <a href="{{ route('settings.index') }}"
           class="menu-item {{ $activeMenu === 'settings' ? 'active' : '' }}">
            <span class="menu-icon">⚙️</span>
            <span class="menu-label-text">Pengaturan</span>
        </a>

        <form action="{{ route('owner.logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-item logout">
                <span class="menu-icon">🚪</span>
                <span class="menu-label-text">Log Out</span>
            </button>
        </form>

    </nav>

</aside>
