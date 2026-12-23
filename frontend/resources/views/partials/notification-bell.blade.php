@php
    $notifRole = ($role ?? 'owner') === 'kasir' ? 'kasir' : 'owner';
    $unreadCount = $notifRole === 'kasir'
        ? ($kasirUnreadNotificationsCount ?? 0)
        : ($ownerUnreadNotificationsCount ?? 0);
    $recentItems = $notifRole === 'kasir'
        ? ($kasirRecentNotifications ?? collect())
        : ($ownerRecentNotifications ?? collect());
    $indexRoute = $notifRole === 'kasir'
        ? route('kasir.notifications.index')
        : route('owner.notifications.index');
    $feedRoute = $notifRole === 'kasir'
        ? route('kasir.notifications.feed')
        : route('owner.notifications.feed');
    $readAllRoute = $notifRole === 'kasir'
        ? route('kasir.notifications.read-all')
        : route('owner.notifications.read-all');
    $readRouteBase = $notifRole === 'kasir'
        ? url('/kasir/notifikasi')
        : url('/owner/notifikasi');
    $initialLatestId = $recentItems->max('id') ?? 0;
    $bellTitle = $notifRole === 'owner' ? 'Notifikasi Stok Menipis' : 'Notifikasi Pesanan & Pembayaran';
    $dropdownHeading = $notifRole === 'owner' ? '⚠️ Notifikasi Stok Menipis' : '🔔 Pesanan & Pembayaran';
    $emptyText = $notifRole === 'owner' ? 'Tidak ada notifikasi stok menipis.' : 'Belum ada notifikasi pesanan baru atau pembayaran berhasil.';
    $footerText = $notifRole === 'owner' ? 'Lihat semua notifikasi stok →' : 'Lihat semua notifikasi kasir →';
    $pollIntervalSeconds = $notifRole === 'kasir'
        ? max(3, min(30, (int) ($kasirSettings->poll_interval_seconds ?? 4)))
        : 4;
    $toastEnabled = $notifRole === 'kasir'
        ? (bool) ($kasirSettings->toast_enabled ?? true)
        : true;
    $soundEnabled = $notifRole === 'kasir'
        ? (bool) ($kasirSettings->sound_enabled ?? true)
        : false;
@endphp

<style>
    .kk-notif-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .kk-live-clock-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .kk-live-clock-pill.is-light {
        background: #f4ece7;
        border-color: #e3d6ce;
        color: #4a2d1e;
    }

    .kk-notif-bell-btn {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.45);
        background: rgba(255, 255, 255, 0.92);
        color: #42230f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        padding: 0;
        transition: transform 0.15s ease, background 0.15s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }

    .kk-notif-bell-btn:hover {
        background: #ffffff;
        transform: translateY(-1px);
    }

    .kk-notif-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #e84d5b;
        color: #ffffff;
        font-size: 10px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    }

    .kk-notif-badge.is-hidden {
        display: none;
    }

    .kk-notif-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 350px;
        max-width: calc(100vw - 24px);
        background: #ffffff;
        color: #42230f;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.22);
        border: 1px solid #eadfd9;
        z-index: 1500;
        display: none;
        overflow: hidden;
        text-align: left;
    }

    .kk-notif-dropdown.open {
        display: block;
    }

    .kk-notif-dropdown-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 12px 14px;
        background: #faf5f2;
        border-bottom: 1px solid #eee4de;
    }

    .kk-notif-dropdown-header strong {
        font-size: 13px;
        color: #42230f;
    }

    .kk-notif-mark-all-btn {
        border: none;
        background: transparent;
        color: #76513b;
        font-size: 11px;
        font-weight: bold;
        cursor: pointer;
        padding: 4px 6px;
        border-radius: 4px;
    }

    .kk-notif-mark-all-btn:hover {
        background: #efe5df;
    }

    .kk-notif-list {
        max-height: 340px;
        overflow-y: auto;
    }

    .kk-notif-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 14px;
        border-bottom: 1px solid #f3ece8;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .kk-notif-item:hover {
        background: #fcf8f6;
    }

    .kk-notif-item.unread {
        background: #fff6f2;
    }

    .kk-notif-item-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f3eae5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .kk-notif-item-body {
        flex: 1;
        min-width: 0;
    }

    .kk-notif-item-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 3px;
    }

    .kk-notif-item-title {
        font-size: 12px;
        font-weight: bold;
        color: #42230f;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kk-notif-role-pill {
        font-size: 9px;
        font-weight: bold;
        padding: 2px 6px;
        border-radius: 999px;
        flex-shrink: 0;
        background: #efe6e1;
        color: #6b422d;
    }

    .kk-notif-role-pill.role-Owner {
        background: #efe6e1;
        color: #6b422d;
    }

    .kk-notif-role-pill.role-Kasir {
        background: #e5efff;
        color: #2f5fa3;
    }

    .kk-notif-role-pill.role-Customer {
        background: #e2f5e9;
        color: #20763f;
    }

    .kk-notif-role-pill.role-Sistem {
        background: #fff0cc;
        color: #9e6b12;
    }

    .kk-notif-item-msg {
        font-size: 11px;
        color: #6f5b4f;
        line-height: 1.4;
        margin-bottom: 4px;
    }

    .kk-notif-item-time {
        font-size: 10px;
        color: #9a897e;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .kk-notif-unread-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #e84d5b;
        display: inline-block;
    }

    .kk-notif-empty {
        padding: 26px 14px;
        text-align: center;
        color: #8c7b71;
        font-size: 12px;
    }

    .kk-notif-dropdown-footer {
        padding: 10px 14px;
        text-align: center;
        background: #faf5f2;
        border-top: 1px solid #eee4de;
    }

    .kk-notif-dropdown-footer a {
        color: #76513b;
        font-size: 12px;
        font-weight: bold;
        text-decoration: none;
    }

    .kk-notif-dropdown-footer a:hover {
        text-decoration: underline;
    }

    .kk-sidebar-notif-badge {
        margin-left: auto;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #e84d5b;
        color: #ffffff;
        font-size: 10px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .kk-toast-stack {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9500;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 360px;
        width: calc(100vw - 32px);
        pointer-events: none;
    }

    .kk-toast {
        position: relative;
        overflow: hidden;
        pointer-events: auto;
        background: #ffffff;
        color: #42230f;
        border: 1px solid #efe5df;
        border-left: 4px solid #76513b;
        border-radius: 12px;
        padding: 13px 14px 15px;
        box-shadow: 0 14px 32px rgba(45, 22, 10, 0.18);
        display: flex;
        align-items: flex-start;
        gap: 11px;
        animation: kkToastIn 0.24s cubic-bezier(0.2, 0.8, 0.2, 1);
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .kk-toast.is-leaving {
        opacity: 0;
        transform: translateX(18px);
    }

    .kk-toast.toast-success {
        border-left-color: #23834d;
    }

    .kk-toast.toast-error {
        border-left-color: #d73535;
    }

    .kk-toast-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #f5ede8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .kk-toast.toast-success .kk-toast-icon {
        background: #e7f6ed;
    }

    .kk-toast.toast-error .kk-toast-icon {
        background: #fdebec;
    }

    .kk-toast-body {
        flex: 1;
        min-width: 0;
    }

    .kk-toast-title {
        font-size: 13px;
        font-weight: 700;
        color: #3c2112;
        margin-bottom: 3px;
    }

    .kk-toast-msg {
        font-size: 12px;
        color: #6b564a;
        line-height: 1.45;
    }

    .kk-toast-close {
        border: none;
        background: transparent;
        color: #99887e;
        font-size: 16px;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 6px;
        line-height: 1;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .kk-toast-close:hover {
        background: #f3ece7;
        color: #42230f;
    }

    .kk-toast-progress {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: rgba(118, 81, 59, 0.72);
        transform-origin: left center;
        animation: kkToastProgress 5.5s linear forwards;
    }

    .kk-toast.toast-success .kk-toast-progress {
        background: #23834d;
    }

    .kk-toast.toast-error .kk-toast-progress {
        background: #d73535;
    }

    @keyframes kkToastIn {
        from {
            opacity: 0;
            transform: translateY(12px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes kkToastProgress {
        from {
            transform: scaleX(1);
        }
        to {
            transform: scaleX(0);
        }
    }
</style>

<div class="kk-notif-wrapper" id="kkNotifWrapper">
    <button
        type="button"
        class="kk-notif-bell-btn"
        id="kkNotifBellBtn"
        aria-label="{{ $bellTitle }}"
        title="{{ $bellTitle }}"
    >
        🔔
        <span
            class="kk-notif-badge {{ $unreadCount > 0 ? '' : 'is-hidden' }}"
            id="kkNotifBadge"
        >
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    </button>

    <div class="kk-notif-dropdown" id="kkNotifDropdown">
        <div class="kk-notif-dropdown-header">
            <strong>{{ $dropdownHeading }}</strong>
            <button
                type="button"
                class="kk-notif-mark-all-btn"
                id="kkNotifMarkAllBtn"
            >
                Tandai semua dibaca
            </button>
        </div>

        <div class="kk-notif-list" id="kkNotifList">
            @forelse($recentItems as $item)
                @php
                    $isRead = $notifRole === 'kasir'
                        ? $item->is_read_kasir
                        : $item->is_read_owner;
                @endphp
                <div
                    class="kk-notif-item {{ $isRead ? '' : 'unread' }}"
                    data-notif-id="{{ $item->id }}"
                >
                    <div class="kk-notif-item-icon">{{ $item->icon() }}</div>
                    <div class="kk-notif-item-body">
                        <div class="kk-notif-item-top">
                            <span class="kk-notif-item-title">{{ $item->title }}</span>
                            <span class="kk-notif-role-pill role-{{ $item->actor_role }}">
                                {{ $item->actor_role }}
                            </span>
                        </div>
                        <div class="kk-notif-item-msg">{{ $item->message }}</div>
                        <div class="kk-notif-item-time">
                            @if(!$isRead)
                                <span class="kk-notif-unread-dot"></span>
                            @endif
                            <span>{{ $item->created_at ? $item->created_at->locale('id')->diffForHumans() : '-' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="kk-notif-empty">
                    {{ $emptyText }}
                </div>
            @endforelse
        </div>

        <div class="kk-notif-dropdown-footer">
            <a href="{{ $indexRoute }}">{{ $footerText }}</a>
        </div>
    </div>
</div>

<div class="kk-toast-stack" id="kkToastStack"></div>

<script>
    (function () {
        if (window.__kkNotifInitialized) {
            return;
        }
        window.__kkNotifInitialized = true;

        const csrfToken = @json(csrf_token());
        const feedUrl = @json($feedRoute);
        const readAllUrl = @json($readAllRoute);
        const readRouteBase = @json($readRouteBase);
        const notifRole = @json($notifRole);
        const emptyText = @json($emptyText);
        const pollIntervalMs = {{ (int) ($pollIntervalSeconds * 1000) }};
        const toastEnabled = @json($toastEnabled);
        const soundEnabled = @json($soundEnabled);

        function playNotifChime() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(784, ctx.currentTime);
                osc.frequency.setValueAtTime(1046, ctx.currentTime + 0.11);
                gain.gain.setValueAtTime(0.08, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.36);
            } catch (e) {}
        }

        window.kkPlayNotifChime = playNotifChime;

        const wrapper = document.getElementById('kkNotifWrapper');
        const bellBtn = document.getElementById('kkNotifBellBtn');
        const dropdown = document.getElementById('kkNotifDropdown');
        const badge = document.getElementById('kkNotifBadge');
        const listEl = document.getElementById('kkNotifList');
        const markAllBtn = document.getElementById('kkNotifMarkAllBtn');
        const toastStack = document.getElementById('kkToastStack');

        if (toastStack && document.body && toastStack.parentNode !== document.body) {
            document.body.appendChild(toastStack);
        }

        let latestId = {{ (int) $initialLatestId }};

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function dismissToast(toast) {
            if (!toast || !toast.parentNode || toast.classList.contains('is-leaving')) return;
            toast.classList.add('is-leaving');
            setTimeout(function () {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 220);
        }

        function showToast(icon, title, message, type) {
            if (!toastStack) return;

            const toast = document.createElement('div');
            toast.className = 'kk-toast' + (type ? ' toast-' + type : '');
            toast.innerHTML =
                '<div class="kk-toast-icon">' + escapeHtml(icon || '🔔') + '</div>' +
                '<div class="kk-toast-body">' +
                    '<div class="kk-toast-title">' + escapeHtml(title) + '</div>' +
                    '<div class="kk-toast-msg">' + escapeHtml(message) + '</div>' +
                '</div>' +
                '<button type="button" class="kk-toast-close" aria-label="Tutup">&times;</button>' +
                '<div class="kk-toast-progress"></div>';

            toast.querySelector('.kk-toast-close').addEventListener('click', function () {
                dismissToast(toast);
            });

            toastStack.appendChild(toast);

            setTimeout(function () {
                dismissToast(toast);
            }, 5500);
        }

        window.kkToast = showToast;

        function updateBadge(count) {
            if (!badge) return;

            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : String(count);
                badge.classList.remove('is-hidden');
            } else {
                badge.classList.add('is-hidden');
            }

            document.querySelectorAll('.kk-sidebar-notif-badge').forEach(function (el) {
                if (count > 0) {
                    el.textContent = count > 99 ? '99+' : String(count);
                    el.style.display = 'inline-flex';
                } else {
                    el.style.display = 'none';
                }
            });
        }

        function renderNotifications(items) {
            if (!listEl) return;

            if (!items || items.length === 0) {
                listEl.innerHTML = '<div class="kk-notif-empty">' + escapeHtml(emptyText) + '</div>';
                return;
            }

            listEl.innerHTML = items.map(function (item) {
                const unreadClass = item.is_read ? '' : ' unread';
                const dotHtml = item.is_read ? '' : '<span class="kk-notif-unread-dot"></span>';

                return '<div class="kk-notif-item' + unreadClass + '" data-notif-id="' + item.id + '">' +
                    '<div class="kk-notif-item-icon">' + escapeHtml(item.icon) + '</div>' +
                    '<div class="kk-notif-item-body">' +
                        '<div class="kk-notif-item-top">' +
                            '<span class="kk-notif-item-title">' + escapeHtml(item.title) + '</span>' +
                            '<span class="kk-notif-role-pill role-' + escapeHtml(item.actor_role) + '">' +
                                escapeHtml(item.actor_role) +
                            '</span>' +
                        '</div>' +
                        '<div class="kk-notif-item-msg">' + escapeHtml(item.message) + '</div>' +
                        '<div class="kk-notif-item-time">' +
                            dotHtml +
                            '<span>' + escapeHtml(item.created_at_human) + '</span>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            }).join('');
        }

        function markOneRead(notifId, rowEl) {
            fetch(readRouteBase + '/' + notifId + '/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function () {
                if (rowEl) {
                    rowEl.classList.remove('unread');
                    const dot = rowEl.querySelector('.kk-notif-unread-dot');
                    if (dot) dot.remove();
                }
                pollNotifications(false);
            })
            .catch(function () {});
        }

        if (bellBtn && dropdown) {
            bellBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });

            document.addEventListener('click', function (e) {
                if (wrapper && !wrapper.contains(e.target)) {
                    dropdown.classList.remove('open');
                }
            });
        }

        if (listEl) {
            listEl.addEventListener('click', function (e) {
                const item = e.target.closest('.kk-notif-item');
                if (item && item.classList.contains('unread')) {
                    const notifId = item.getAttribute('data-notif-id');
                    if (notifId) {
                        markOneRead(notifId, item);
                    }
                }
            });
        }

        if (markAllBtn) {
            markAllBtn.addEventListener('click', function () {
                fetch(readAllUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function () {
                    updateBadge(0);
                    document.querySelectorAll('.kk-notif-item.unread').forEach(function (el) {
                        el.classList.remove('unread');
                        const dot = el.querySelector('.kk-notif-unread-dot');
                        if (dot) dot.remove();
                    });
                    pollNotifications(false);
                })
                .catch(function () {});
            });
        }

        function pollNotifications(showNewToasts) {
            const url = feedUrl + '?after_id=' + encodeURIComponent(latestId);

            fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function (res) {
                if (!res.ok) return null;
                return res.json();
            })
            .then(function (data) {
                if (!data) return;

                updateBadge(data.unread_count || 0);
                renderNotifications(data.notifications || []);

                if (showNewToasts && Array.isArray(data.new_items) && data.new_items.length > 0) {
                    if (soundEnabled) {
                        playNotifChime();
                    }

                    if (toastEnabled) {
                        data.new_items.forEach(function (item) {
                            let toastType;
                            if (notifRole === 'owner' && String(item.title || '').includes('Habis')) {
                                toastType = 'error';
                            } else if (notifRole === 'kasir' && item.category === 'transaksi') {
                                toastType = 'success';
                            }

                            showToast(
                                item.icon || '🔔',
                                item.title,
                                item.message,
                                toastType
                            );
                        });
                    }
                }

                if (typeof data.latest_id === 'number' && data.latest_id > latestId) {
                    latestId = data.latest_id;
                }

                window.dispatchEvent(new CustomEvent('kk:notif-updated', { detail: data }));
            })
            .catch(function () {});
        }

        window.kkRefreshNotifications = function () {
            pollNotifications(false);
        };
        window.kkUpdateNotifBadge = updateBadge;

        @if(session('success'))
            showToast('✅', 'Berhasil', @json(session('success')), 'success');
        @endif

        @if(session('error'))
            showToast('⚠️', 'Perhatian', @json(session('error')), 'error');
        @endif

        window.addEventListener('pageshow', function () {
            pollNotifications(false);
        });

        setInterval(function () {
            pollNotifications(true);
        }, pollIntervalMs);
    })();

    (function () {
        if (window.__kkClockInitialized) {
            return;
        }
        window.__kkClockInitialized = true;

        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        function pad2(num) {
            return String(num).padStart(2, '0');
        }

        function tzLabel(date) {
            const offsetMinutes = -date.getTimezoneOffset();
            if (offsetMinutes === 480) return 'WITA';
            if (offsetMinutes === 540) return 'WIT';
            return 'WIB';
        }

        function updateLiveClocks() {
            const els = document.querySelectorAll('[data-kk-live-datetime]');
            if (els.length === 0) return;

            const now = new Date();
            const text =
                days[now.getDay()] + ', ' +
                pad2(now.getDate()) + ' ' +
                months[now.getMonth()] + ' ' +
                now.getFullYear() + ' • ' +
                pad2(now.getHours()) + ':' +
                pad2(now.getMinutes()) + ':' +
                pad2(now.getSeconds()) + ' ' +
                tzLabel(now);

            els.forEach(function (el) {
                const prefix = el.getAttribute('data-kk-prefix') || '';
                el.textContent = prefix + text;
            });
        }

        updateLiveClocks();
        setInterval(updateLiveClocks, 1000);
    })();
</script>

@include('partials.confirm-dialog')
