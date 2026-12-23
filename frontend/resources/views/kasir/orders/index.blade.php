
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Kasir - KEDAI KARO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8f5f2;
            color: #38251e;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #fff;
            padding: 25px 18px;
            box-shadow: 2px 0 12px rgba(0,0,0,.06);
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            padding: 0 8px;
            font-size: 19px;
            font-weight: bold;
            color: #6b3828;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .menu-label {
            font-size: 11px;
            color: #a89a93;
            font-weight: bold;
            margin: 0 10px 12px;
            letter-spacing: 1px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #715d54;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #f5e8e2;
            color: #8b4934;
            font-weight: bold;
        }

        .menu-icon {
            font-size: 19px;
            width: 24px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout {
            border-top: 1px solid #eee5e0;
            padding-top: 15px;
        }

        .logout form {
            width: 100%;
        }

        .logout button {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .header p {
            font-size: 13px;
            color: #9a8980;
        }

        .content-card {
            background: #fff;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .card-heading h2 {
            font-size: 17px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-form input {
            width: 260px;
            padding: 10px 13px;
            border: 1px solid #e8ddd7;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .search-form input:focus {
            border-color: #9a5b43;
        }

        .search-form button {
            background: #80452f;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px 17px;
            cursor: pointer;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #faf6f3;
        }

        th {
            padding: 14px 12px;
            text-align: left;
            font-size: 12px;
            color: #806b60;
            font-weight: bold;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #f0ebe8;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #fdfaf8;
        }

        .order-number {
            font-weight: bold;
            color: #75422f;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-menunggu {
            background: #fff3d9;
            color: #a36c13;
        }

        .status-diproses {
            background: #e5efff;
            color: #3569a8;
        }

        .status-selesai {
            background: #e1f5e8;
            color: #31834c;
        }

        .status-dibatalkan {
            background: #ffe5e5;
            color: #bd4242;
        }

        .status-default {
            background: #f0eeec;
            color: #71665f;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #a3958d;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav > div:first-child {
            margin-bottom: 12px;
            font-size: 12px;
            color: #8e7e75;
        }

        .pagination a,
        .pagination span[aria-current="page"] span {
            display: inline-block;
            padding: 7px 11px;
            margin: 2px;
            border: 1px solid #eadfd9;
            border-radius: 6px;
            text-decoration: none;
            color: #75422f;
            font-size: 12px;
        }

        .pagination span[aria-current="page"] span {
            background: #80452f;
            color: white;
        }

        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 7px 11px;
            color: #aaa;
            font-size: 12px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .alert-success {
            background: #e1f5e8;
            color: #216b38;
        }

        .alert-error {
            background: #ffe5e5;
            color: #a93232;
        }

        .action-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .status-select {
            padding: 6px 8px;
            border: 1px solid #dfd3cd;
            border-radius: 6px;
            font-size: 12px;
            background: #fff;
            color: #38251e;
        }

        .btn-mini {
            border: none;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            background: #80452f;
            color: #fff;
        }

        .btn-pay {
            background: #23834d;
            color: #fff;
        }

        .paid-tag {
            font-size: 11px;
            font-weight: bold;
            color: #23834d;
            background: #e1f5e8;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .pay-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1600;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .pay-modal.show {
            display: flex;
        }

        .pay-modal-box {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .pay-modal-box h3 {
            font-size: 17px;
            margin-bottom: 12px;
        }

        .pay-modal-box .form-group {
            margin-bottom: 14px;
        }

        .pay-modal-box label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .pay-modal-box select {
            width: 100%;
            padding: 10px;
            border: 1px solid #dfd3cd;
            border-radius: 7px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand span,
            .menu-label,
            .menu-item .menu-text {
                display: none;
            }

            .menu-item {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .content-card {
                padding: 16px;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
                min-width: 0;
            }

            .header h1 {
                font-size: 21px;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.kasir-sidebar', ['active' => 'orders'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        @include('partials.panel-header', [
            'title' => 'Daftar Pesanan',
            'subtitle' => 'Kelola dan pantau pesanan pelanggan KEDAI KARO.',
            'role' => 'kasir',
        ])

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="content-card kk-page-surface">

            <div class="card-heading">
                <h2>Data Pesanan</h2>

                <form action="{{ route('kasir.orders.index') }}"
                      method="GET"
                      class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nomor pesanan, pelanggan, status..."
                        value="{{ request('search') }}"
                    >

                    <button type="submit">Cari</button>
                </form>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Meja</th>
                            <th>Waktu Pesanan</th>
                            <th>Total Pesanan</th>
                            <th>Status Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pesanan as $index => $order)

                            @php
                                $status = strtolower($order->order_status ?? '');

                                $statusClass = match ($status) {
                                    'menunggu' => 'status-menunggu',
                                    'diproses' => 'status-diproses',
                                    'siap saji' => 'status-diproses',
                                    'selesai' => 'status-selesai',
                                    'dibatalkan' => 'status-dibatalkan',
                                    default => 'status-default',
                                };

                                $payStatus = strtolower($order->transaction?->payment_status ?? '');
                                $isPaid = $payStatus === 'berhasil';
                                $isFailed = $payStatus === 'gagal';
                                $isDigital = in_array($order->payment_method, ['QRIS', 'Transfer'], true);
                                $methodLabel = $order->payment_method ?: 'Tunai';
                                $totalFormatted = 'Rp ' . number_format((float) $order->total_amount, 0, ',', '.');
                            @endphp

                            <tr>
                                <td>
                                    {{ $pesanan->firstItem() + $index }}
                                </td>

                                <td class="order-number">
                                    {{ $order->order_number }}
                                </td>

                                <td>
                                    @if(!empty($order->customer_name))
                                        <strong>{{ $order->customer_name }}</strong>
                                    @else
                                        <span style="color:#9a897e;">-</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $order->diningTable?->table_number ?? ('Meja #' . $order->dining_table_id) }}
                                </td>

                                <td>
                                    {{ $order->ordered_at
                                        ? \Carbon\Carbon::parse($order->ordered_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $totalFormatted }}
                                </td>

                                <td>
                                    @if($isPaid)
                                        <span class="paid-tag" style="white-space:nowrap;">✓ Lunas ({{ $methodLabel }})</span>
                                    @elseif($isDigital)
                                        <span class="status status-menunggu" style="white-space:nowrap;">⏳ Menunggu ({{ $methodLabel }})</span>
                                    @elseif($isFailed)
                                        <span class="status status-dibatalkan" style="white-space:nowrap;">✕ Gagal ({{ $methodLabel }})</span>
                                    @else
                                        <span class="status status-menunggu" style="white-space:nowrap;">⏳ Menunggu Pembayaran ({{ $methodLabel }})</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ $order->order_status ?? 'Tidak diketahui' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-wrap">
                                        <form action="{{ route('kasir.orders.update-status', $order->id) }}" method="POST" style="display:flex;gap:5px;align-items:center;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="order_status" class="status-select">
                                                @foreach(['Menunggu', 'Diproses', 'Siap Saji', 'Selesai', 'Dibatalkan'] as $opt)
                                                    <option value="{{ $opt }}" {{ $order->order_status === $opt ? 'selected' : '' }}>
                                                        {{ $opt }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn-mini">Simpan</button>
                                        </form>

                                        @if(!$isPaid && !$isDigital)
                                            <button
                                                type="button"
                                                class="btn-mini btn-pay"
                                                onclick="openPayModal({{ $order->id }}, @js($order->order_number), @js($totalFormatted))"
                                            >
                                                Bayar Tunai
                                            </button>
                                        @endif

                                        <a href="{{ route('kasir.orders.kitchen-receipt', $order->id) }}"
                                           class="btn-mini"
                                           style="background:#B45309;color:#fff;text-decoration:none;white-space:nowrap;">
                                            🍳 Struk Dapur
                                        </a>

                                        @if($isPaid && $order->transaction)
                                            <a href="{{ route('kasir.transactions.receipt', ['transaction' => $order->transaction->id, 'type' => 'pelanggan']) }}"
                                               class="btn-mini"
                                               style="background:#452006;color:#fff;text-decoration:none;white-space:nowrap;">
                                                🧾 Struk
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9">
                                    <div class="empty">
                                        <div class="empty-icon">🍽️</div>
                                        <p>Belum ada data pesanan.</p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="pagination">
                {{ $pesanan->links() }}
            </div>

        </div>

    </main>

</div>

    <div class="pay-modal" id="payModal" onclick="if(event.target === this) closePayModal()">
        <div class="pay-modal-box">
            <h3>Proses Pembayaran</h3>
            <p id="payModalInfo" style="font-size:13px;color:#715d54;margin-bottom:14px;"></p>

            <form id="payModalForm" method="POST" action="">
                @csrf
                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <input type="hidden" name="payment_method" value="Tunai">
                    <input type="text" value="Tunai (Bayar di Kasir)" readonly style="background:#f5f0ed;color:#5c483d;">
                </div>

                <div class="form-group">
                    <label for="payStatus">Status Pembayaran (Manual)</label>
                    <select id="payStatus" name="payment_status" required>
                        <option value="Berhasil">Lunas / Berhasil</option>
                        <option value="Menunggu">Menunggu Pembayaran</option>
                        <option value="Gagal">Gagal</option>
                    </select>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px;">
                    <button type="button" class="btn-mini" style="background:#dfd3cd;color:#38251e;" onclick="closePayModal()">Batal</button>
                    <button type="submit" class="btn-mini btn-pay">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPayModal(orderId, orderNumber, totalFormatted) {
            const modal = document.getElementById('payModal');
            const form = document.getElementById('payModalForm');
            const info = document.getElementById('payModalInfo');
            form.action = @json(url('/kasir/pesanan')) + '/' + orderId + '/bayar';
            info.textContent = 'Pesanan: ' + orderNumber + ' • Total: ' + totalFormatted;
            modal.classList.add('show');
        }

        function closePayModal() {
            document.getElementById('payModal').classList.remove('show');
        }
    </script>

</body>
</html>
