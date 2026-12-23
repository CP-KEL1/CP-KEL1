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

        <a href="{{ route('dashboard.kasir') }}"
           class="menu-item {{ $activeMenu === 'dashboard' ? 'active' : '' }}">
            <span class="menu-icon">📊</span>
            <span class="menu-label-text">Dashboard</span>
        </a>

        <a href="{{ route('kasir.transactions.index') }}"
           class="menu-item {{ $activeMenu === 'transactions' ? 'active' : '' }}">
            <span class="menu-icon">💰</span>
            <span class="menu-label-text">Transaksi</span>
        </a>

        <a href="{{ route('kasir.orders.index') }}"
           class="menu-item {{ $activeMenu === 'orders' ? 'active' : '' }}">
            <span class="menu-icon">🍽️</span>
            <span class="menu-label-text">Pesanan</span>
        </a>

        <hr class="menu-divider">

        <a href="{{ route('kasir.notifications.index') }}"
           class="menu-item {{ $activeMenu === 'notifications' ? 'active' : '' }}">
            <span class="menu-icon">🔔</span>
            <span class="menu-label-text">Notifikasi</span>
            @if(($kasirUnreadNotificationsCount ?? 0) > 0)
                <span class="kk-sidebar-notif-badge">{{ $kasirUnreadNotificationsCount }}</span>
            @endif
        </a>

        <a href="{{ route('kasir.closing.index') }}"
           class="menu-item {{ $activeMenu === 'closing' ? 'active' : '' }}">
            <span class="menu-icon">🧾</span>
            <span class="menu-label-text">Closing Kasir</span>
        </a>

        <hr class="menu-divider">

        <a href="{{ route('kasir.settings.index') }}"
           class="menu-item {{ $activeMenu === 'settings' ? 'active' : '' }}">
            <span class="menu-icon">⚙️</span>
            <span class="menu-label-text">Pengaturan</span>
        </a>

        <form action="{{ route('kasir.logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-item logout">
                <span class="menu-icon">🚪</span>
                <span class="menu-label-text">Log Out</span>
            </button>
        </form>

    </nav>

</aside>
