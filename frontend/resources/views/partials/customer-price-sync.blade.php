@php
    $syncQrCode = $qrCode ?? null;
    $updatesList = $customerPriceUpdates ?? collect();
    $initialPriceLatestId = $updatesList->max('id') ?? 0;
    $priceUpdatesUrl = route('customer.price-updates');
@endphp

<style>
    .kk-cust-bell-btn {
        position: relative;
        background: rgba(255, 255, 255, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .kk-cust-bell-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        border-radius: 999px;
        background: #ff6b35;
        color: #ffffff;
        font-size: 9px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .kk-cust-bell-badge.is-hidden {
        display: none;
    }

    .kk-cust-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1800;
        justify-content: center;
        align-items: flex-end;
        padding: 12px;
    }

    .kk-cust-modal-overlay.open {
        display: flex;
    }

    .kk-cust-modal-sheet {
        width: 100%;
        max-width: 410px;
        max-height: 80vh;
        background: #ffffff;
        color: #432b1d;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24);
    }

    .kk-cust-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        background: #a18f8f;
        color: #ffffff;
    }

    .kk-cust-modal-head strong {
        font-size: 14px;
    }

    .kk-cust-modal-close {
        border: none;
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
    }

    .kk-cust-modal-body {
        padding: 14px 16px;
        overflow-y: auto;
    }

    .kk-cust-section-label {
        font-size: 11px;
        font-weight: bold;
        color: #8a6c62;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin: 6px 0 10px;
    }

    .kk-cust-update-item {
        border: 1px solid #eee4de;
        background: #fffaf6;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 9px;
    }

    .kk-cust-update-title {
        font-size: 12px;
        font-weight: bold;
        color: #432b1d;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 4px;
    }

    .kk-cust-dir-pill {
        font-size: 9px;
        font-weight: bold;
        padding: 2px 7px;
        border-radius: 999px;
    }

    .kk-cust-dir-up {
        background: #fdeaea;
        color: #b52d2d;
    }

    .kk-cust-dir-down {
        background: #e1f5e8;
        color: #216b38;
    }

    .kk-cust-price-diff {
        font-size: 12px;
        margin-bottom: 4px;
    }

    .kk-cust-old-price {
        text-decoration: line-through;
        color: #9b8a80;
        font-size: 10px;
        margin-right: 4px;
        font-weight: normal;
    }

    .kk-cust-price-badge {
        display: inline-block;
        background: #ff8b28;
        color: #ffffff;
        font-size: 8px;
        font-weight: bold;
        padding: 2px 5px;
        border-radius: 4px;
        margin-left: 3px;
        vertical-align: middle;
    }

    .kk-cust-update-time {
        font-size: 10px;
        color: #938276;
    }

    .kk-cust-empty {
        text-align: center;
        padding: 18px 8px;
        color: #938276;
        font-size: 12px;
    }

    .kk-cust-toast {
        position: fixed;
        bottom: 68px;
        left: 50%;
        transform: translateX(-50%);
        width: calc(100% - 24px);
        max-width: 400px;
        background: #42230f;
        color: #ffffff;
        border-radius: 11px;
        padding: 11px 14px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        z-index: 1900;
        display: none;
        align-items: center;
        gap: 10px;
    }

    .kk-cust-toast.show {
        display: flex;
    }

    .kk-cust-toast-text {
        flex: 1;
        font-size: 12px;
        line-height: 1.4;
    }

    .kk-cust-toast-close {
        border: none;
        background: transparent;
        color: #ffffff;
        font-size: 18px;
        cursor: pointer;
    }

    .kk-cust-live-cart-alert {
        display: none;
        background: #fff3cd;
        color: #856404;
        padding: 11px 12px;
        border-radius: 9px;
        margin-bottom: 14px;
        font-size: 12px;
        line-height: 1.5;
    }

    .kk-cust-live-cart-alert.show {
        display: block;
    }
</style>

<div class="kk-cust-modal-overlay" id="kkCustNotifModal" onclick="if(event.target===this) closeCustomerPriceModal()">
    <div class="kk-cust-modal-sheet">
        <div class="kk-cust-modal-head">
            <strong>🔔 Update Harga &amp; Info Owner</strong>
            <button type="button" class="kk-cust-modal-close" onclick="closeCustomerPriceModal()">&times;</button>
        </div>

        <div class="kk-cust-modal-body">
            <div class="kk-cust-section-label">🏷️ Update Harga Terbaru dari Owner</div>
            <div id="kkCustPriceUpdatesList">
                @forelse($updatesList as $upd)
                    @php
                        $meta = $upd->metadata ?? [];
                        $oldP = $meta['old_price'] ?? null;
                        $newP = $meta['new_price'] ?? null;
                        $dir = $meta['direction'] ?? null;
                    @endphp
                    <div class="kk-cust-update-item">
                        <div class="kk-cust-update-title">
                            <span>{{ $meta['menu_name'] ?? $upd->title }}</span>
                            @if($dir === 'up')
                                <span class="kk-cust-dir-pill kk-cust-dir-up">Harga Naik</span>
                            @elseif($dir === 'down')
                                <span class="kk-cust-dir-pill kk-cust-dir-down">Harga Turun</span>
                            @endif
                        </div>

                        @if($oldP !== null && $newP !== null)
                            <div class="kk-cust-price-diff">
                                <span class="kk-cust-old-price">Rp {{ number_format((float) $oldP, 0, ',', '.') }}</span>
                                <strong>&rarr; Rp {{ number_format((float) $newP, 0, ',', '.') }}</strong>
                            </div>
                        @else
                            <div class="kk-cust-price-diff">{{ $upd->message }}</div>
                        @endif

                        <div class="kk-cust-update-time">
                            Diperbarui oleh {{ $upd->actor_name }} • {{ $upd->created_at ? $upd->created_at->locale('id')->diffForHumans() : '-' }}
                        </div>
                    </div>
                @empty
                    <div class="kk-cust-empty">
                        Belum ada perubahan harga terbaru dari Owner.
                    </div>
                @endforelse
            </div>

            @if($syncQrCode)
                <div class="kk-cust-section-label" style="margin-top:14px;">🛍️ Aktivitas Pesanan Meja Ini</div>
                <div id="kkCustTableUpdatesList">
                    <div class="kk-cust-empty">Menunggu pembaruan pesanan...</div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="kk-cust-toast" id="kkCustToast">
    <span style="font-size:18px;">🏷️</span>
    <div class="kk-cust-toast-text" id="kkCustToastText"></div>
    <button type="button" class="kk-cust-toast-close" onclick="document.getElementById('kkCustToast').classList.remove('show')">&times;</button>
</div>

<script>
    function openCustomerPriceModal() {
        const modal = document.getElementById('kkCustNotifModal');
        if (modal) modal.classList.add('open');
        try {
            localStorage.setItem('kk_cust_seen_price_id', String(window.__kkCustLatestPriceId || 0));
        } catch (e) {}
    }

    function closeCustomerPriceModal() {
        const modal = document.getElementById('kkCustNotifModal');
        if (modal) modal.classList.remove('open');
    }

    (function () {
        if (window.__kkCustSyncInitialized) return;
        window.__kkCustSyncInitialized = true;

        const endpointUrl = @json($priceUpdatesUrl);
        const qrCode = @json($syncQrCode ?? '');
        window.__kkCustLatestPriceId = {{ (int) $initialPriceLatestId }};

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function showCustToast(msg) {
            const toast = document.getElementById('kkCustToast');
            const text = document.getElementById('kkCustToastText');
            if (!toast || !text) return;
            text.textContent = msg;
            toast.classList.add('show');
            setTimeout(function () {
                toast.classList.remove('show');
            }, 6000);
        }

        function renderPriceUpdates(items) {
            const container = document.getElementById('kkCustPriceUpdatesList');
            if (!container) return;

            if (!items || items.length === 0) {
                container.innerHTML = '<div class="kk-cust-empty">Belum ada perubahan harga terbaru dari Owner.</div>';
                return;
            }

            container.innerHTML = items.map(function (item) {
                const meta = item.metadata || {};
                const dirHtml = meta.direction === 'up'
                    ? '<span class="kk-cust-dir-pill kk-cust-dir-up">Harga Naik</span>'
                    : (meta.direction === 'down' ? '<span class="kk-cust-dir-pill kk-cust-dir-down">Harga Turun</span>' : '');

                let diffHtml = '<div class="kk-cust-price-diff">' + escapeHtml(item.message) + '</div>';
                if (meta.old_price !== undefined && meta.new_price !== undefined) {
                    const oldFmt = 'Rp ' + Number(meta.old_price).toLocaleString('id-ID');
                    const newFmt = 'Rp ' + Number(meta.new_price).toLocaleString('id-ID');
                    diffHtml = '<div class="kk-cust-price-diff">' +
                        '<span class="kk-cust-old-price">' + oldFmt + '</span>' +
                        '<strong>&rarr; ' + newFmt + '</strong>' +
                        '</div>';
                }

                return '<div class="kk-cust-update-item">' +
                    '<div class="kk-cust-update-title">' +
                        '<span>' + escapeHtml(meta.menu_name || item.title) + '</span>' +
                        dirHtml +
                    '</div>' +
                    diffHtml +
                    '<div class="kk-cust-update-time">Diperbarui oleh ' + escapeHtml(item.actor_name) + ' • ' + escapeHtml(item.created_at_human) + '</div>' +
                '</div>';
            }).join('');
        }

        function renderTableUpdates(items) {
            const container = document.getElementById('kkCustTableUpdatesList');
            if (!container) return;

            if (!items || items.length === 0) {
                container.innerHTML = '<div class="kk-cust-empty">Belum ada aktivitas pesanan untuk meja ini.</div>';
                return;
            }

            container.innerHTML = items.map(function (item) {
                return '<div class="kk-cust-update-item">' +
                    '<div class="kk-cust-update-title"><span>' + escapeHtml(item.icon + ' ' + item.title) + '</span></div>' +
                    '<div class="kk-cust-price-diff">' + escapeHtml(item.message) + '</div>' +
                    '<div class="kk-cust-update-time">' + escapeHtml(item.created_at_human) + '</div>' +
                '</div>';
            }).join('');
        }

        function syncMenuDomPrices(menusMap) {
            if (!menusMap) return;

            document.querySelectorAll('[data-menu-price-id]').forEach(function (el) {
                const menuId = el.getAttribute('data-menu-price-id');
                const info = menusMap[menuId];
                if (!info) return;

                const isPlain = el.getAttribute('data-price-style') === 'plain';
                const formattedCurrent = isPlain ? info.price_formatted_plain : info.price_formatted;

                if (info.has_recent_price_update && info.previous_price_formatted) {
                    el.innerHTML =
                        '<span class="kk-cust-old-price">' + escapeHtml(info.previous_price_formatted) + '</span>' +
                        '<span>' + escapeHtml(formattedCurrent) + '</span>' +
                        '<span class="kk-cust-price-badge">Update</span>';
                } else {
                    el.textContent = formattedCurrent;
                }
            });
        }

        function checkCartLiveAlert(newUpdates) {
            const cartContainer = document.querySelector('[data-cart-page="true"]');
            const alertBox = document.getElementById('kkCustLiveCartAlert');
            if (!cartContainer || !alertBox || !Array.isArray(newUpdates) || newUpdates.length === 0) return;

            const cartIds = (cartContainer.getAttribute('data-cart-menu-ids') || '')
                .split(',')
                .map(function (v) { return v.trim(); })
                .filter(Boolean);

            const affected = newUpdates.filter(function (upd) {
                const mid = upd.metadata && upd.metadata.menu_id ? String(upd.metadata.menu_id) : '';
                return mid && cartIds.includes(mid);
            });

            if (affected.length > 0) {
                alertBox.classList.add('show');
            }
        }

        function pollCustomerUpdates() {
            const url = endpointUrl + '?after_id=' + encodeURIComponent(window.__kkCustLatestPriceId) +
                (qrCode ? '&qr_code=' + encodeURIComponent(qrCode) : '');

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

                const updates = data.price_updates || [];
                document.querySelectorAll('.kk-cust-bell-badge').forEach(function (b) {
                    if (updates.length > 0) {
                        b.textContent = updates.length > 99 ? '99+' : String(updates.length);
                        b.classList.remove('is-hidden');
                    } else {
                        b.classList.add('is-hidden');
                    }
                });

                renderPriceUpdates(updates);
                if (qrCode) {
                    renderTableUpdates(data.table_updates || []);
                }
                syncMenuDomPrices(data.menus || {});

                if (Array.isArray(data.new_updates) && data.new_updates.length > 0) {
                    const latestNew = data.new_updates[data.new_updates.length - 1];
                    showCustToast(latestNew.message);
                    checkCartLiveAlert(data.new_updates);
                }

                if (typeof data.latest_id === 'number' && data.latest_id > window.__kkCustLatestPriceId) {
                    window.__kkCustLatestPriceId = data.latest_id;
                }
            })
            .catch(function () {});
        }

        pollCustomerUpdates();
        setInterval(pollCustomerUpdates, 5000);
    })();
</script>
