
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - KEDAI KARO</title>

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
        }

        .header h1 {
            font-size: 24px;
            color: #42230f;
            margin-bottom: 8px;
        }

        .header p {
            color: #42230f;
            font-size: 13px;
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

        .dashboard-content {
            background: #fff;
            border-radius: 10px;
            min-height: calc(100vh - 115px);
            padding: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #fff;
            padding: 18px;
            border-radius: 9px;
            min-height: 115px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-label {
            font-size: 12px;
            color: #999;
        }

        .stat-value {
            font-size: 25px;
            font-weight: bold;
            color: #42230f;
            margin: 12px 0;
        }

        .stat-change {
            font-size: 11px;
            font-weight: bold;
        }

        .positive {
            color: #e34b59;
        }

        .negative {
            color: #42230f;
        }

        .transaction-card {
            background: #fff;
            border-radius: 10px;
            padding: 22px 18px;
            min-height: 250px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.06);
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .transaction-header h2 {
            font-size: 16px;
            color: #42230f;
        }

        .search-box {
            width: 170px;
            border: none;
            border-bottom: 1px solid #eee;
            outline: none;
            font-size: 12px;
            padding: 8px;
            color: #42230f;
        }

        .search-box::placeholder {
            color: #aaa;
        }

        .transaction-list {
            display: flex;
            flex-direction: column;
        }

        .transaction-row {
            display: grid;
            grid-template-columns: 1fr 1.2fr 1fr 0.7fr;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f1f1;
            font-size: 12px;
        }

        .invoice {
            font-weight: bold;
            color: #42230f;
        }

        .transaction-date {
            color: #999;
        }

        .amount {
            font-weight: bold;
            color: #42230f;
        }

        .status {
            font-weight: bold;
            text-align: right;
        }

        .paid {
            color: #e34b59;
        }

        .unpaid {
            color: #42230f;
        }

        .empty-message {
            text-align: center;
            color: #999;
            padding: 30px 10px;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .sidebar {
                width: 190px;
                padding: 18px 12px;
            }

            .logo img {
                width: 130px;
                height: 130px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .stat-value {
                font-size: 20px;
            }

            .main-content {
                padding: 20px 15px;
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

            .menu-item {
                font-size: 13px;
                padding: 9px 5px;
                gap: 5px;
            }

            .menu-icon {
                width: 28px;
                font-size: 20px;
            }

            .main-content {
                padding: 18px 12px;
            }

            .header h1 {
                font-size: 21px;
            }

            .dashboard-content {
                padding: 13px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                min-height: 110px;
            }

            .transaction-card {
                padding: 18px 12px;
            }

            .transaction-header {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 15px;
            }

            .search-box {
                width: 100%;
            }

            .transaction-row {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                font-size: 11px;
            }

            .status {
                text-align: left;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.kasir-sidebar', ['active' => 'dashboard'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        @include('partials.panel-header', [
            'title' => 'Dashboard Kasir',
            'subtitle' => 'Selamat datang, ' . (auth('kasir')->user()?->name ?? auth()->user()?->name ?? 'Kasir') . '!',
            'role' => 'kasir',
        ])

        <section class="dashboard-content kk-page-surface">

            <!-- STATISTIK -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-label">
                        Saldo Awal Shift
                    </div>

                    <div class="stat-value">
                        Rp {{ number_format($saldoAwal ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-change positive" title="{{ $activeShift?->note ?? '' }}">
                        Dibuka {{ $activeShift?->opened_at ? $activeShift->opened_at->format('H:i') . ' WIB' : 'hari ini' }}
                        @if(!empty($activeShift?->note))
                            • {{ \Illuminate\Support\Str::limit($activeShift->note, 24) }}
                        @endif
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        Total Penjualan Hari Ini
                    </div>

                    <div class="stat-value">
                        Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}
                    </div>

                    <div class="stat-change {{ $persentasePenjualan >= 0 ? 'positive' : 'negative' }}">
                        {{ $persentasePenjualan >= 0 ? '↑' : '↓' }}
                        {{ number_format(abs($persentasePenjualan), 1, ',', '.') }}%
                        dari kemarin
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        Transaksi Hari Ini
                    </div>

                    <div class="stat-value">
                        {{ number_format($jumlahTransaksiHariIni, 0, ',', '.') }}
                    </div>

                    <div class="stat-change positive">
                        Transaksi pembayaran berhasil
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        Pesanan Diproses
                    </div>

                    <div class="stat-value">
                        {{ number_format($pesananDiproses, 0, ',', '.') }}
                    </div>

                    <div class="stat-change negative">
                        Pesanan yang sedang dikerjakan
                    </div>
                </div>

            </div>

            <!-- TRANSAKSI TERBARU -->
            <div class="transaction-card">

                <div class="transaction-header">
                    <h2>Transaksi Terbaru</h2>

                    <input
                        type="text"
                        id="searchTransaction"
                        class="search-box"
                        placeholder="Cari transaksi..."
                    >
                </div>

                <div class="transaction-list" id="transactionList">

                    @forelse ($transaksiTerbaru as $transaksi)

                        @php
                            $statusBerhasil = strtolower($transaksi->payment_status ?? '') === 'berhasil';

                            $nomorPesanan = optional($transaksi->order)->order_number
                                ?? 'Pesanan #' . $transaksi->order_id;
                        @endphp

                        <div class="transaction-row">

                            <div class="invoice">
                                {{ $nomorPesanan }}
                                @if(!empty(optional($transaksi->order)->customer_name))
                                    <div style="font-size:11px;font-weight:normal;color:#7b6659;margin-top:2px;">
                                        👤 {{ $transaksi->order->customer_name }}
                                    </div>
                                @endif
                            </div>

                            <div class="transaction-date">
                                {{ $transaksi->transaction_at
                                    ? $transaksi->transaction_at->format('d/m/Y H:i')
                                    : '-' }}
                            </div>

                            <div class="amount">
                                Rp {{ number_format($transaksi->amount, 0, ',', '.') }}
                            </div>

                            <div class="status {{ $statusBerhasil ? 'paid' : 'unpaid' }}">
                                {{ $statusBerhasil
                                    ? 'Lunas'
                                    : (in_array($transaksi->payment_method, ['QRIS', 'Transfer'], true)
                                        ? 'Menunggu'
                                        : ($transaksi->payment_status ?? 'Menunggu Pembayaran')) }}
                            </div>

                        </div>

                    @empty

                        <div class="empty-message">
                            Belum ada data transaksi.
                        </div>

                    @endforelse

                </div>

                <div class="empty-message" id="emptyMessage" style="display: none;">
                    Transaksi tidak ditemukan.
                </div>

            </div>

        </section>

    </main>

</div>

<script>
    const searchInput = document.getElementById('searchTransaction');
    const transactionRows = document.querySelectorAll('.transaction-row');
    const emptyMessage = document.getElementById('emptyMessage');

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        transactionRows.forEach(function (row) {

            const transactionText = row.textContent.toLowerCase();

            if (transactionText.includes(keyword)) {
                row.style.display = 'grid';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }

        });

        emptyMessage.style.display =
            visibleCount === 0 && transactionRows.length > 0
                ? 'block'
                : 'none';

    });
</script>

</body>
</html>
