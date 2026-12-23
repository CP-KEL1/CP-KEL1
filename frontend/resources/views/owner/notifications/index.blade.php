<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Stok Menipis - KEDAI KARO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #a18e87;
            color: #42230f;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            min-width: 245px;
            background: white;
            padding: 22px 14px;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo img {
            width: 155px;
            height: 155px;
            object-fit: contain;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 48px;
            padding: 9px 8px;
            color: #42230f;
            text-decoration: none;
            font-size: 16px;
            border-radius: 7px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #fff0eb;
        }

        .menu-icon {
            width: 38px;
            flex-shrink: 0;
            text-align: center;
            font-size: 27px;
        }

        .menu-divider {
            border: none;
            border-top: 1px solid #42230f;
            margin: 12px 8px;
        }

        .logout {
            color: #e84d5b;
            font-weight: bold;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 17px 8px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px 25px;
            gap: 15px;
        }

        .header h1 {
            font-size: 29px;
            color: #42230f;
            margin-bottom: 4px;
        }

        .header p,
        .date,
        .profile-info {
            color: white;
        }

        .header p {
            font-size: 12px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date {
            font-size: 11px;
            white-space: nowrap;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;
            border-left: 1px solid white;
            padding-left: 12px;
        }

        .profile-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            font-weight: bold;
        }

        .profile-info {
            font-size: 11px;
            line-height: 1.5;
        }

        .content {
            background: white;
            border-radius: 5px;
            min-height: calc(100vh - 105px);
            padding: 22px;
        }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .success {
            background: #d9f0dc;
            color: #236b32;
        }

        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #f6f0ee;
            padding: 18px 15px;
            border-radius: 10px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-icon {
            font-size: 28px;
            width: 36px;
            text-align: center;
        }

        .stat-label {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: bold;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-header h3 {
            font-size: 18px;
        }

        button {
            cursor: pointer;
            border: none;
            border-radius: 7px;
            padding: 10px 16px;
            font-size: 13px;
        }

        .brown-button {
            background: #76513b;
            color: white;
        }

        .brown-button:hover {
            background: #5d3d2c;
        }

        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e8ded8;
            color: #42230f;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 13px;
        }

        .filter-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1.8fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            background: white;
            color: #42230f;
            font-size: 13px;
        }

        .notif-feed {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .notif-card {
            border: 1px solid #ece3de;
            border-radius: 9px;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            background: #ffffff;
        }

        .notif-card.unread {
            background: #fff7f3;
            border-color: #ebc9b9;
        }

        .notif-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            background: #f3eae5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .notif-card-body {
            flex: 1;
            min-width: 0;
        }

        .notif-card-top {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 5px;
        }

        .notif-card-title {
            font-size: 14px;
            font-weight: bold;
        }

        .badge-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            background: #f0e8e4;
            color: #6b422d;
        }

        .badge-unread {
            background: #fde2e4;
            color: #b8323e;
        }

        .badge-low-stock {
            background: #fff0cc;
            color: #9e6b12;
        }

        .restock-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #76513b;
            color: white;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .restock-btn:hover {
            background: #5d3d2c;
        }

        .notif-card-msg {
            font-size: 13px;
            color: #5e4c41;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .notif-card-meta {
            font-size: 11px;
            color: #8c7b71;
        }

        .read-btn {
            background: #efe6e1;
            color: #42230f;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .read-btn:hover {
            background: #e1d2ca;
        }

        .empty {
            text-align: center;
            padding: 36px;
            color: #806c5d;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 750px) {
            .dashboard {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                min-width: 0;
            }
            .logo {
                margin-bottom: 10px;
            }
            .logo img {
                width: 100px;
                height: 100px;
            }
            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .filter-form {
                grid-template-columns: 1fr;
            }
            .notif-card {
                flex-direction: column;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>
<body>

<div class="dashboard">
    @include('partials.owner-sidebar', ['active' => 'notifications'])

    <main class="main-content">
        @include('partials.panel-header', [
            'title' => 'Notifikasi Stok Menipis',
            'subtitle' => 'Pemberitahuan otomatis ketika stok menu mulai menipis (1–100) atau habis (0).',
            'role' => 'owner',
        ])

        <section class="content kk-page-surface">
            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon">⚠️</div>
                    <div>
                        <div class="stat-label">Total Notifikasi Stok</div>
                        <div class="stat-value">{{ number_format($totalCount, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📩</div>
                    <div>
                        <div class="stat-label">Belum Dibaca</div>
                        <div class="stat-value" style="color:#e84d5b;">{{ number_format($unreadCount, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div>
                        <div class="stat-label">Menu Stok Menipis</div>
                        <div class="stat-value" style="color:#c58216;">{{ number_format($lowStockMenusCount, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">❌</div>
                    <div>
                        <div class="stat-label">Menu Stok Habis</div>
                        <div class="stat-value" style="color:#e84d5b;">{{ number_format($outOfStockMenusCount, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="section-header">
                <h3>Riwayat Notifikasi Stok Menipis</h3>

                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('stock.index') }}" class="reset-button">
                        📦 Kelola Stok
                    </a>

                    <form action="{{ route('owner.notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit" class="brown-button">
                            ✓ Tandai Semua Dibaca
                        </button>
                    </form>
                </div>
            </div>

            <div class="filter-panel">
                <form action="{{ route('owner.notifications.index') }}" method="GET" class="filter-form">
                    <div class="form-group">
                        <label for="search">Cari Menu / Pesan</label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            placeholder="Cari nama menu atau pesan stok..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="stock_condition">Kondisi Stok</label>
                        <select name="stock_condition" id="stock_condition">
                            <option value="">Semua Kondisi</option>
                            <option value="menipis" {{ request('stock_condition') === 'menipis' ? 'selected' : '' }}>
                                Stok Menipis (1–100)
                            </option>
                            <option value="habis" {{ request('stock_condition') === 'habis' ? 'selected' : '' }}>
                                Stok Habis (0)
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status Baca</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                        </select>
                    </div>

                    <div style="display:flex;gap:7px;">
                        <button type="submit" class="brown-button">Filter</button>
                        <a href="{{ route('owner.notifications.index') }}" class="reset-button">Reset</a>
                    </div>
                </form>
            </div>

            <div class="notif-feed">
                @forelse($notifications as $notif)
                    @php
                        $isOutOfStock = str_contains($notif->title, 'Habis');
                    @endphp
                    <div class="notif-card {{ $notif->is_read_owner ? '' : 'unread' }}">
                        <div class="notif-card-icon">{{ $notif->icon() }}</div>
                        <div class="notif-card-body">
                            <div class="notif-card-top">
                                <span class="notif-card-title">{{ $notif->title }}</span>
                                <span class="badge-pill {{ $isOutOfStock ? 'badge-unread' : 'badge-low-stock' }}">
                                    {{ $isOutOfStock ? 'Stok Habis' : 'Stok Menipis' }}
                                </span>
                                @if(!$notif->is_read_owner)
                                    <span class="badge-pill badge-unread">Baru</span>
                                @endif
                            </div>
                            <div class="notif-card-msg">{{ $notif->message }}</div>
                            <div class="notif-card-meta">
                                {{ $notif->created_at ? $notif->created_at->format('d/m/Y H:i:s') : '-' }}
                                ({{ $notif->created_at ? $notif->created_at->locale('id')->diffForHumans() : '-' }})
                            </div>
                        </div>

                        <div style="display:flex; gap:8px; align-items:center; flex-shrink:0;">
                            <a href="{{ route('stock.index') }}" class="restock-btn">Restok</a>

                            @if(!$notif->is_read_owner)
                                <form action="{{ route('owner.notifications.read', $notif->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="read-btn">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        Belum ada notifikasi stok menipis. Semua stok menu saat ini dalam kondisi aman.
                    </div>
                @endforelse
            </div>

            <div class="pagination">
                {{ $notifications->links() }}
            </div>
        </section>
    </main>
</div>

</body>
</html>
