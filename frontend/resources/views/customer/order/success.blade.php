<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - KEDAI KARO</title>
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
            max-width: 430px;
            min-height: 100vh;
            margin: auto;
            background: #FFFFFF;
            padding-bottom: 30px;
        }
        .header {
            height: 56px;
            background: #9B8989;
            color: #FFFFFF;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            padding: 22px 16px;
        }
        .success-icon {
            width: 66px;
            height: 66px;
            margin: 0 auto 12px;
            background: #009900;
            color: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: bold;
        }
        .success-title {
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            color: #401B01;
            margin-bottom: 3px;
        }
        .order-sub {
            text-align: center;
            font-size: 11px;
            color: #897070;
            margin-bottom: 18px;
        }

        /* 4-STAGE STEPPER (Gambar 5.9, F11) */
        .stepper {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin-bottom: 16px;
            position: relative;
        }
        .step-item {
            text-align: center;
            position: relative;
        }
        .step-dot {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            margin: 0 auto 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            background: #EDE4E0;
            color: #897070;
            border: 2px solid #E6DDDD;
        }
        .step-item.active .step-dot {
            background: #FF8B28;
            color: #FFFFFF;
            border-color: #FF8B28;
            box-shadow: 0 3px 8px rgba(255, 139, 40, 0.35);
        }
        .step-item.done .step-dot {
            background: #009900;
            color: #FFFFFF;
            border-color: #009900;
        }
        .step-label {
            font-size: 9px;
            font-weight: 600;
            color: #401B01;
            line-height: 1.3;
        }
        .step-time {
            font-size: 9px;
            color: #897070;
            margin-top: 2px;
        }

        /* AI WAIT-TIME ESTIMATOR (F15, NF09) */
        .wait-pill-wrap {
            text-align: center;
            margin-bottom: 18px;
        }
        .wait-pill {
            display: inline-block;
            background: #EDE4E0;
            color: #401B01;
            border-radius: 10px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
        }
        .wait-note {
            font-size: 10px;
            color: #897070;
            margin-top: 6px;
            line-height: 1.45;
        }

        .section {
            border: 1px solid #EDE4E0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 16px;
        }
        .section h3 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pay-badge {
            font-size: 10px;
            padding: 3px 9px;
            border-radius: 999px;
            background: #EDE4E0;
            color: #401B01;
        }
        .pay-badge.paid {
            background: #e1f5e8;
            color: #009900;
        }
        .pay-badge.waiting {
            background: #fff0cc;
            color: #9e6b12;
        }
        .alert-msg {
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 14px;
            text-align: center;
        }
        .alert-msg.success {
            background: #e2f5e9;
            color: #1b7a3d;
            border: 1px solid #b7e4c7;
        }
        .alert-msg.error {
            background: #FCE5E5;
            color: #F03737;
            border: 1px solid #f5c2c2;
        }
        .barcode-section {
            border: 1.5px dashed #1b7a3d;
            background: #f6fcf8;
            border-radius: 12px;
            padding: 16px 14px;
            margin-bottom: 16px;
            text-align: center;
        }
        .barcode-section.pending {
            border-color: #d99b1e;
            background: #fffaf0;
        }
        .barcode-section h3 {
            font-size: 13.5px;
            font-weight: 700;
            color: #401B01;
            margin-bottom: 4px;
        }
        .barcode-sub {
            font-size: 10.5px;
            color: #1b7a3d;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .barcode-section.pending .barcode-sub {
            color: #9e6b12;
        }
        .barcode-img-frame {
            display: inline-flex;
            padding: 9px;
            background: #FFFFFF;
            border: 1px solid #e6d7bd;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .barcode-img-frame img {
            width: 185px;
            height: 185px;
            display: block;
        }
        .barcode-bank-note {
            margin-top: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            background: #FFFFFF;
            border: 1px solid #e6d7bd;
            font-size: 11px;
            color: #401B01;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            text-align: left;
        }
        .copy-rek-btn {
            border: none;
            background: #76513b;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            flex-shrink: 0;
        }
        .btn-pay-now {
            width: 100%;
            margin-top: 12px;
            border: none;
            border-radius: 10px;
            padding: 12px 14px;
            background: #1b7a3d;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-pay-now:hover {
            background: #156230;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #897070;
            margin-bottom: 7px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #EDE4E0;
            padding-top: 10px;
            margin-top: 8px;
            font-weight: 700;
            font-size: 14px;
            color: #401B01;
        }
        .total-row .red { color: #F03737; }

        .btn-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-secondary {
            background: #EDE4E0;
            color: #401B01;
        }
        .btn-primary {
            background: #F03737;
            color: #FFFFFF;
        }

        /* MODAL DETAIL ITEM */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1600;
            justify-content: center;
            align-items: flex-end;
            padding: 12px;
        }
        .modal-overlay.open { display: flex; }
        .modal-sheet {
            width: 100%;
            max-width: 410px;
            max-height: 82vh;
            background: #FFFFFF;
            border-radius: 16px;
            padding: 18px 16px;
            overflow-y: auto;
        }
        .modal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #EDE4E0;
        }
        .order-item {
            padding: 10px 0;
            border-bottom: 1px solid #f2ece9;
        }
        .item-top {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
        }
        .item-detail { font-size: 11px; color: #897070; margin-top: 3px; }
        .item-note {
            background: #FCE5E5;
            color: #F03737;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            margin-top: 5px;
            display: inline-block;
        }

        @media print {
            body { background: white; }
            .container { max-width: 100%; }
            .no-print { display: none !important; }
            .modal-overlay { position: static; display: block !important; background: none; padding: 0; }
        }
    </style>
    @include('customer.partials.customer-theme')
</head>

<body>

@php
    $stepIndex = match ($order->order_status) {
        'Menunggu' => 0,
        'Diproses' => 1,
        'Siap Saji' => 2,
        'Selesai' => 3,
        default => -1,
    };
    $isPaid = strtolower($order->transaction?->payment_status ?? '') === 'berhasil';
    $isDigital = in_array($order->payment_method, ['QRIS', 'Transfer'], true);
    $payBadgeText = $isPaid
        ? '✓ Lunas (' . ($order->payment_method ?? $order->transaction?->payment_method) . ')'
        : ($isDigital ? '⏳ Menunggu' : ($order->transaction?->payment_status ?? 'Menunggu Pembayaran'));
    $payBadgeClass = $isPaid ? 'paid' : ($isDigital ? 'waiting' : '');
@endphp

<div class="container">

    <header class="header no-print">
        <div class="header-left">
            <a href="{{ route('customer.orders.track', ['qr_code' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Status Pesanan</h2>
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
            <div class="alert-msg success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-msg error">{{ session('error') }}</div>
        @endif

        <div class="success-icon">✓</div>

        <h2 class="success-title">
            {{ $order->order_status === 'Dibatalkan' ? 'Pesanan Dibatalkan' : ($isDigital && !$isPaid ? 'Pesanan Dibuat • Silakan Bayar' : 'Pesanan Berhasil') }}
        </h2>
        <p class="order-sub">
            Order #{{ $order->order_number }} • {{ $table->table_number }}
        </p>

        <div class="stepper" id="orderStepper">
            @foreach([
                ['key' => 'Menunggu', 'label' => 'Menerima Pesanan', 'icon' => '🧾'],
                ['key' => 'Diproses', 'label' => 'Diproses Dapur', 'icon' => '🍳'],
                ['key' => 'Siap Saji', 'label' => 'Siap Saji', 'icon' => '🍽️'],
                ['key' => 'Selesai', 'label' => 'Selesai', 'icon' => '✅'],
            ] as $idx => $st)
                @php
                    $cls = '';
                    if ($stepIndex > $idx || ($stepIndex === 3 && $idx === 3)) {
                        $cls = 'done';
                    } elseif ($stepIndex === $idx) {
                        $cls = 'active';
                    }
                @endphp
                <div class="step-item {{ $cls }}" data-step-idx="{{ $idx }}" data-step-key="{{ $st['key'] }}">
                    <div class="step-dot">{{ $st['icon'] }}</div>
                    <div class="step-label">{{ $st['label'] }}</div>
                    <div class="step-time">{{ $stepTimes[$st['key']] ?? '--:--' }}</div>
                </div>
            @endforeach
        </div>

        <div class="wait-pill-wrap">
            <div class="wait-pill" id="waitEstimatePill">
                @if($waitEstimate['estimated_minutes'] > 0)
                    ⏱ ~ {{ $waitEstimate['estimated_minutes'] }} Menit
                @else
                    ✓ {{ $order->order_status }}
                @endif
            </div>
            <div class="wait-note" id="waitEstimateNote">
                {{ $waitEstimate['note'] }}
            </div>
        </div>

        @if($isDigital && !$isPaid && !empty($paymentBarcode))
            <section class="barcode-section pending no-print" id="pendingBarcodeSection">
                <h3>Scan Barcode Pembayaran {{ $paymentBarcode['method'] }}</h3>
                <div class="barcode-sub">⏳ Status: Menunggu Pembayaran • Otomatis Lunas Setelah Dibayar</div>

                <div class="barcode-img-frame">
                    <img src="{{ $paymentBarcode['qr_image'] }}" alt="Barcode Pembayaran {{ $paymentBarcode['method'] }}">
                </div>

                <div style="font-size:16px;font-weight:700;color:#F03737;">
                    {{ $paymentBarcode['amount_formatted'] }}
                </div>
                @if(($paymentBarcode['admin_fee'] ?? 0) > 0)
                    <div style="font-size:10px;color:#7c675b;margin-top:2px;">
                        Pesanan {{ $paymentBarcode['order_amount_formatted'] }} + Biaya QRIS {{ $paymentBarcode['admin_fee_formatted'] }}
                    </div>
                @endif
                <div style="font-size:10.5px;color:#7c675b;margin-top:2px;">
                    KEDAI KARO NEW • NMID: {{ $paymentBarcode['nmid'] ?? 'ID1026507649899' }} • {{ $order->order_number }} • {{ $table->table_number }}
                </div>

                @if($paymentBarcode['method'] === 'Transfer')
                    <div class="barcode-bank-note">
                        <div>
                            <strong>{{ $paymentBarcode['bank_name'] }}</strong><br>
                            {{ $paymentBarcode['account_number'] }} • a.n. {{ $paymentBarcode['account_holder'] }}
                        </div>
                        <button type="button" class="copy-rek-btn" id="copySuccessRekBtn" data-account="{{ str_replace(' ', '', $paymentBarcode['account_number']) }}">
                            Salin
                        </button>
                    </div>
                @endif

                <form action="{{ route('customer.order.confirm-payment', ['qr_code' => $table->qr_code, 'order_number' => $order->order_number]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-pay-now">
                        ✓ Saya Sudah Bayar ({{ $paymentBarcode['method'] }})
                    </button>
                </form>

                <p style="font-size:10px;color:#7c675b;margin-top:8px;line-height:1.4;">
                    Setelah pembayaran selesai, status otomatis berubah menjadi <strong>Lunas</strong> tanpa menunggu verifikasi manual kasir.
                </p>
            </section>
        @elseif($isDigital && $isPaid)
            <section class="barcode-section no-print">
                <h3>✓ Pembayaran {{ $order->payment_method }} Lunas</h3>
                <div class="barcode-sub" style="margin-bottom:0;">Pembayaran telah terkonfirmasi otomatis tanpa menunggu verifikasi kasir.</div>
            </section>
        @endif

        <section class="section">
            <h3>
                <span>Detail Pesanan</span>
                <span class="pay-badge {{ $payBadgeClass }}" id="paymentStatusBadge">
                    {{ $payBadgeText }}
                </span>
            </h3>

            <div class="info-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->payment_method ?? $order->transaction?->payment_method ?? 'Bayar di Kasir' }}</strong>
            </div>

            <div class="info-row">
                <span>Subtotal:</span>
                <span>Rp. {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="info-row">
                <span>Pajak (10%):</span>
                <span>Rp. {{ number_format($tax, 0, ',', '.') }}</span>
            </div>

            <div class="total-row">
                <span>Total:</span>
                <span class="red">Rp. {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </section>

        <div class="btn-row no-print">
            <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="btn btn-secondary">
                Pesanan Lainnya
            </a>

            <button type="button" class="btn btn-primary" onclick="document.getElementById('detailModal').classList.add('open')">
                Lihat Detail
            </button>
        </div>

    </main>

</div>

<!-- MODAL RINCIAN ITEM & CETAK -->
<div class="modal-overlay" id="detailModal" onclick="if(event.target===this) this.classList.remove('open')">
    <div class="modal-sheet">
        <div class="modal-head">
            <strong style="font-size:14px;">Rincian {{ $order->order_number }}</strong>
            <button type="button" class="no-print" onclick="document.getElementById('detailModal').classList.remove('open')" style="border:none;background:none;font-size:22px;cursor:pointer;">&times;</button>
        </div>

        @foreach($order->items as $item)
            <div class="order-item">
                <div class="item-top">
                    <span>{{ $item->menu->name ?? 'Menu tidak tersedia' }}</span>
                    <span>Rp. {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="item-detail">
                    {{ $item->quantity }} x Rp. {{ number_format($item->unit_price, 0, ',', '.') }}
                </div>
                @if($item->note)
                    <div class="item-note">{{ $item->note }}</div>
                @endif
            </div>
        @endforeach

        <div class="total-row" style="margin-top:12px;">
            <span>Total</span>
            <span class="red">Rp. {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>

        <button type="button" onclick="window.print()" class="btn btn-secondary no-print" style="width:100%;margin-top:14px;">
            🖨️ Cetak Bukti Pesanan
        </button>
    </div>
</div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

<script>
    (function () {
        const statusUrl = @json(route('customer.order.status-json', ['qr_code' => $table->qr_code, 'order_number' => $order->order_number]));

        function pollOrderStatus() {
            fetch(statusUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (!data || !data.ok) return;

                const idx = data.step_index;
                const times = data.step_times || {};

                document.querySelectorAll('#orderStepper .step-item').forEach(el => {
                    const sIdx = parseInt(el.getAttribute('data-step-idx'), 10);
                    const sKey = el.getAttribute('data-step-key');
                    el.classList.remove('active', 'done');

                    if (idx > sIdx || (idx === 3 && sIdx === 3)) {
                        el.classList.add('done');
                    } else if (idx === sIdx) {
                        el.classList.add('active');
                    }

                    const tEl = el.querySelector('.step-time');
                    if (tEl && times[sKey]) {
                        tEl.textContent = times[sKey];
                    }
                });

                const pill = document.getElementById('waitEstimatePill');
                const note = document.getElementById('waitEstimateNote');
                if (pill && data.wait_estimate) {
                    pill.textContent = data.wait_estimate.estimated_minutes > 0
                        ? '⏱ ~ ' + data.wait_estimate.estimated_minutes + ' Menit'
                        : '✓ ' + data.order_status;
                }
                if (note && data.wait_estimate) {
                    note.textContent = data.wait_estimate.note;
                }

                const payBadge = document.getElementById('paymentStatusBadge');
                if (payBadge) {
                    const statusText = String(data.payment_status || '');
                    const isPaid = statusText.toLowerCase() === 'lunas' || String(data.payment_status_raw || '').toLowerCase() === 'berhasil';
                    const isDigital = @json($isDigital);
                    const methodLabel = @json($order->payment_method ?? $order->transaction?->payment_method ?? '');
                    payBadge.textContent = isPaid
                        ? (methodLabel ? '✓ Lunas (' + methodLabel + ')' : '✓ Lunas')
                        : (isDigital ? '⏳ Menunggu' : statusText);
                    payBadge.classList.toggle('paid', isPaid);
                    payBadge.classList.toggle('waiting', !isPaid && isDigital);
                }
            })
            .catch(() => {});
        }

        const copyBtn = document.getElementById('copySuccessRekBtn');
        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                const rek = this.getAttribute('data-account') || '';
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(rek).then(() => {
                        copyBtn.textContent = 'Tersalin!';
                        setTimeout(() => { copyBtn.textContent = 'Salin'; }, 1600);
                    }).catch(() => {});
                }
            });
        }

        setInterval(pollOrderStatus, 5000);
    })();
</script>

</body>
</html>
