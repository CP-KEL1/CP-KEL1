<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Kasir - KEDAI KARO</title>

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

        .sidebar {
            width: 220px;
            background: #fff;
            padding: 20px 16px;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo img {
            width: 150px;
            height: 150px;
            object-fit: contain;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 10px;
            color: #999;
            text-decoration: none;
            font-size: 15px;
            border-radius: 7px;
            transition: 0.2s;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
            text-align: left;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #fff0eb;
            color: #df4855;
        }

        .menu-icon {
            width: 30px;
            text-align: center;
            font-size: 23px;
        }

        .menu-divider {
            border: none;
            border-top: 1px solid #ddd;
            margin: 15px 0;
        }

        .logout {
            color: #e84d5b;
            font-weight: bold;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 24px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .header h1 {
            font-size: 24px;
            color: #42230f;
            margin-bottom: 6px;
        }

        .header p {
            color: #42230f;
            font-size: 13px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #42230f;
        }

        .content-card {
            background: #fff;
            border-radius: 10px;
            min-height: calc(100vh - 115px);
            padding: 22px;
        }

        .alert-success {
            background: #e8f6ec;
            color: #216b38;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #faf6f4;
            padding: 15px;
            border-radius: 9px;
            border: 1px solid #efe5e0;
        }

        .stat-label {
            font-size: 12px;
            color: #88776e;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: bold;
        }

        .section-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .btn-primary {
            border: none;
            background: #df4855;
            color: #fff;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            background: #eee4df;
            color: #42230f;
            padding: 10px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
        }

        .filter-panel {
            background: #faf5f3;
            border: 1px solid #efe4de;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 18px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1.8fr 1fr 1fr auto;
            gap: 10px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 12px;
            background: #fff;
        }

        .notif-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .notif-row {
            border: 1px solid #f0e8e4;
            border-radius: 9px;
            padding: 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .notif-row.unread {
            background: #fff7f4;
            border-color: #f4c8be;
        }

        .notif-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #fff0eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .notif-body {
            flex: 1;
            min-width: 0;
        }

        .notif-head {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 4px;
        }

        .notif-title {
            font-size: 14px;
            font-weight: bold;
        }

        .pill {
            font-size: 10px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 999px;
            background: #f2ebe7;
            color: #6b422d;
        }

        .pill-unread {
            background: #ffe1e4;
            color: #c2303e;
        }

        .pill-order {
            background: #fff0cc;
            color: #9e6b12;
        }

        .pill-paid {
            background: #e3f6ea;
            color: #1f7a43;
        }

        .btn-link-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #76513b;
            color: #fff;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .btn-link-action:hover {
            background: #5d3d2c;
        }

        .notif-msg {
            font-size: 13px;
            color: #5e4c41;
            line-height: 1.45;
            margin-bottom: 5px;
        }

        .notif-time {
            font-size: 11px;
            color: #96877e;
        }

        .btn-read {
            border: none;
            background: #fff0eb;
            color: #df4855;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            flex-shrink: 0;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 35px 10px;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 950px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .dashboard {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 12px;
            }
            .logo {
                margin-bottom: 10px;
            }
            .logo img {
                width: 90px;
                height: 90px;
            }
            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }
            .filter-form {
                grid-template-columns: 1fr;
            }
            .notif-row {
                flex-direction: column;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>
<body>

<div class="dashboard">
    @include('partials.kasir-sidebar', ['active' => 'notifications'])

    <main class="main-content">
        @include('partials.panel-header', [
            'title' => 'Notifikasi Kasir',
            'subtitle' => 'Pemberitahuan otomatis setiap ada pesanan baru masuk dan transaksi pembayaran berhasil.',
            'role' => 'kasir',
        ])

        <section class="content-card kk-page-surface">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Notifikasi</div>
                    <div class="stat-value" id="kasirStatTotal">{{ number_format($totalCount, 0, ',', '.') }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Belum Dibaca</div>
                    <div class="stat-value" id="kasirStatUnread" style="color:#df4855;">{{ number_format($unreadCount, 0, ',', '.') }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Pesanan Baru</div>
                    <div class="stat-value" id="kasirStatOrders" style="color:#c58216;">{{ number_format($newOrderCount, 0, ',', '.') }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Pembayaran Berhasil</div>
                    <div class="stat-value" id="kasirStatPaid" style="color:#23834d;">{{ number_format($paidTransactionCount, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="section-top">
                <h2>Riwayat Pesanan Baru &amp; Pembayaran Berhasil</h2>

                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    <a href="{{ route('kasir.orders.index') }}" class="btn-reset">🍽️ Kelola Pesanan</a>
                    <a href="{{ route('kasir.transactions.index') }}" class="btn-reset">💰 Transaksi</a>

                    <form action="{{ route('kasir.notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary">✓ Tandai Semua Dibaca</button>
                    </form>
                </div>
            </div>

            <div class="filter-panel">
                <form action="{{ route('kasir.notifications.index') }}" method="GET" class="filter-form">
                    <div class="form-group">
                        <label for="search">Cari</label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            placeholder="Cari nomor pesanan, meja, atau pesan..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="category">Jenis Notifikasi</label>
                        <select name="category" id="category">
                            <option value="">Semua Jenis</option>
                            <option value="pesanan" {{ request('category') === 'pesanan' ? 'selected' : '' }}>
                                Pesanan Baru
                            </option>
                            <option value="transaksi" {{ request('category') === 'transaksi' ? 'selected' : '' }}>
                                Pembayaran Berhasil
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="">Semua</option>
                            <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                        </select>
                    </div>

                    <div style="display:flex;gap:6px;">
                        <button type="submit" class="btn-primary">Filter</button>
                        <a href="{{ route('kasir.notifications.index') }}" class="btn-reset">Reset</a>
                    </div>
                </form>
            </div>

            <div class="notif-list" id="kasirNotifList">
                @forelse($notifications as $notif)
                    @php
                        $isTransaction = $notif->category === 'transaksi';
                    @endphp
                    <div
                        class="notif-row {{ $notif->is_read_kasir ? '' : 'unread' }}"
                        data-notif-id="{{ $notif->id }}"
                        data-unread="{{ $notif->is_read_kasir ? '0' : '1' }}"
                    >
                        <div class="notif-icon">{{ $notif->icon() }}</div>
                        <div class="notif-body">
                            <div class="notif-head">
                                <span class="notif-title">{{ $notif->title }}</span>
                                <span class="pill {{ $isTransaction ? 'pill-paid' : 'pill-order' }}">
                                    {{ $isTransaction ? 'Pembayaran Berhasil' : 'Pesanan Baru' }}
                                </span>
                                @if(!$notif->is_read_kasir)
                                    <span class="pill pill-unread">Baru</span>
                                @endif
                            </div>
                            <div class="notif-msg">{{ $notif->message }}</div>
                            <div class="notif-time">
                                {{ $notif->created_at ? $notif->created_at->format('d/m/Y H:i:s') : '-' }}
                                ({{ $notif->created_at ? $notif->created_at->locale('id')->diffForHumans() : '-' }})
                            </div>
                        </div>

                        <div style="display:flex; gap:8px; align-items:center; flex-shrink:0;">
                            @if($isTransaction)
                                <a href="{{ route('kasir.notifications.open', $notif->id) }}" class="btn-link-action js-notif-open">Lihat Transaksi</a>
                            @else
                                <a href="{{ route('kasir.notifications.open', $notif->id) }}" class="btn-link-action js-notif-open">Lihat Pesanan</a>
                            @endif

                            @if(!$notif->is_read_kasir)
                                <form action="{{ route('kasir.notifications.read', $notif->id) }}" method="POST" class="js-notif-read-form">
                                    @csrf
                                    <button type="submit" class="btn-read">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty">Belum ada notifikasi pesanan baru atau pembayaran berhasil.</div>
                @endforelse
            </div>

            <div class="pagination">
                {{ $notifications->links() }}
            </div>
        </section>
    </main>
</div>

@php
    $kasirNotifHasFilters = request()->filled('search') || request()->filled('category') || request()->filled('status');
    $kasirNotifIsFirstPage = $notifications->currentPage() === 1;
    $kasirNotifOpenUrlBase = url('/kasir/notifikasi');
    $kasirNotifCsrfToken = csrf_token();
@endphp

<script>
    (function () {
        const listEl = document.getElementById('kasirNotifList');
        const statTotalEl = document.getElementById('kasirStatTotal');
        const statUnreadEl = document.getElementById('kasirStatUnread');
        const statOrdersEl = document.getElementById('kasirStatOrders');
        const statPaidEl = document.getElementById('kasirStatPaid');

        const canPrependLive = @json(!$kasirNotifHasFilters && $kasirNotifIsFirstPage);
        const openUrlBase = @json($kasirNotifOpenUrlBase);
        const csrfToken = @json($kasirNotifCsrfToken);

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatNumber(n) {
            return Number(n || 0).toLocaleString('id-ID');
        }

        function parseStatValue(el) {
            if (!el) return 0;
            const digits = String(el.textContent || '').replace(/[^\d]/g, '');
            return digits ? parseInt(digits, 10) : 0;
        }

        function markRowReadInDom(row) {
            if (!row) return false;
            const wasUnread = row.getAttribute('data-unread') === '1' || row.classList.contains('unread');
            row.classList.remove('unread');
            row.setAttribute('data-unread', '0');

            const newBadge = row.querySelector('.pill-unread');
            if (newBadge) {
                newBadge.remove();
            }

            const readForm = row.querySelector('.js-notif-read-form');
            if (readForm) {
                readForm.remove();
            }

            return wasUnread;
        }

        function buildRowHtml(item) {
            const isTransaction = item.category === 'transaksi';
            const pillClass = isTransaction ? 'pill-paid' : 'pill-order';
            const pillText = isTransaction ? 'Pembayaran Berhasil' : 'Pesanan Baru';
            const actionText = isTransaction ? 'Lihat Transaksi' : 'Lihat Pesanan';
            const openHref = openUrlBase + '/' + encodeURIComponent(item.id) + '/buka';
            const unreadClass = item.is_read ? '' : ' unread';
            const unreadData = item.is_read ? '0' : '1';
            const newPill = item.is_read ? '' : '<span class="pill pill-unread">Baru</span>';
            const readForm = item.is_read
                ? ''
                : '<form action="' + escapeHtml(openUrlBase + '/' + item.id + '/read') + '" method="POST" class="js-notif-read-form">' +
                    '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '">' +
                    '<button type="submit" class="btn-read">Tandai dibaca</button>' +
                  '</form>';
            const timestampText = item.created_at_full || item.created_at_formatted || '-';

            return '<div class="notif-row' + unreadClass + '" data-notif-id="' + escapeHtml(item.id) + '" data-unread="' + unreadData + '">' +
                '<div class="notif-icon">' + escapeHtml(item.icon || '🔔') + '</div>' +
                '<div class="notif-body">' +
                    '<div class="notif-head">' +
                        '<span class="notif-title">' + escapeHtml(item.title) + '</span>' +
                        '<span class="pill ' + pillClass + '">' + pillText + '</span>' +
                        newPill +
                    '</div>' +
                    '<div class="notif-msg">' + escapeHtml(item.message) + '</div>' +
                    '<div class="notif-time">' + escapeHtml(timestampText) + ' (' + escapeHtml(item.created_at_human || '-') + ')</div>' +
                '</div>' +
                '<div style="display:flex; gap:8px; align-items:center; flex-shrink:0;">' +
                    '<a href="' + escapeHtml(openHref) + '" class="btn-link-action js-notif-open">' + actionText + '</a>' +
                    readForm +
                '</div>' +
            '</div>';
        }

        if (listEl) {
            listEl.addEventListener('click', function (e) {
                const openLink = e.target.closest('.js-notif-open');
                if (!openLink) return;

                const row = openLink.closest('.notif-row');
                if (markRowReadInDom(row) && statUnreadEl) {
                    const nextUnread = Math.max(0, parseStatValue(statUnreadEl) - 1);
                    statUnreadEl.textContent = formatNumber(nextUnread);
                    if (typeof window.kkUpdateNotifBadge === 'function') {
                        window.kkUpdateNotifBadge(nextUnread);
                    }
                }
            });
        }

        window.addEventListener('kk:notif-updated', function (e) {
            const detail = e.detail || {};

            if (statTotalEl && typeof detail.total_count === 'number') {
                statTotalEl.textContent = formatNumber(detail.total_count);
            }
            if (statUnreadEl && typeof detail.unread_count === 'number') {
                statUnreadEl.textContent = formatNumber(detail.unread_count);
            }
            if (statOrdersEl && typeof detail.new_order_count === 'number') {
                statOrdersEl.textContent = formatNumber(detail.new_order_count);
            }
            if (statPaidEl && typeof detail.paid_transaction_count === 'number') {
                statPaidEl.textContent = formatNumber(detail.paid_transaction_count);
            }

            if (Array.isArray(detail.unread_ids) && listEl) {
                const unreadSet = new Set(detail.unread_ids.map(function (id) { return String(id); }));
                listEl.querySelectorAll('.notif-row[data-notif-id]').forEach(function (row) {
                    const id = String(row.getAttribute('data-notif-id'));
                    if (!unreadSet.has(id)) {
                        markRowReadInDom(row);
                    }
                });
            }

            if (canPrependLive && listEl && Array.isArray(detail.new_items) && detail.new_items.length > 0) {
                const emptyEl = listEl.querySelector('.empty');
                if (emptyEl) {
                    emptyEl.remove();
                }

                detail.new_items.forEach(function (item) {
                    if (listEl.querySelector('.notif-row[data-notif-id="' + item.id + '"]')) {
                        return;
                    }
                    listEl.insertAdjacentHTML('afterbegin', buildRowHtml(item));
                });
            }
        });

        window.addEventListener('pageshow', function () {
            if (typeof window.kkRefreshNotifications === 'function') {
                window.kkRefreshNotifications();
            }
        });
    })();
</script>

</body>
</html>
