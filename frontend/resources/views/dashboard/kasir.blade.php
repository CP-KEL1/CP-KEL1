
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Kedai Karo New</title>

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
            width: 300px;
            background: #ffffff;
            padding: 25px 24px;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 55px;
        }

        .logo img {
            width: 200px;
            height: 200px;
            object-fit: contain;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px 12px;
            color: #999999;
            text-decoration: none;
            font-size: 20px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #fff0eb;
            color: #df4855;
        }

        .menu-icon {
            width: 70px;
            text-align: center;
            font-size: 35px;
        }

        .menu-divider {
            border: none;
            border-top: 1px solid #42230f;
            margin: 20px 0;
        }

        .logout {
            color: #e84d5b;
            font-weight: bold;
        }

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 35px 32px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 28px;
            color: #42230f;
            margin-bottom: 10px;
        }

        .header p {
            color: #42230f;
            font-size: 14px;
        }

        .profile {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #42230f;
        }

        /* AREA DASHBOARD */
        .dashboard-content {
            background: #ffffff;
            border-radius: 12px;
            min-height: calc(100vh - 135px);
            padding: 24px;
        }

        /* KARTU STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            padding: 25px 24px;
            border-radius: 12px;
            min-height: 160px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-label {
            font-size: 14px;
            color: #999999;
        }

        .stat-value {
            font-size: 31px;
            font-weight: bold;
            color: #42230f;
            margin: 18px 0;
        }

        .stat-change {
            font-size: 13px;
            font-weight: bold;
        }

        .positive {
            color: #e34b59;
        }

        .negative {
            color: #42230f;
        }

        /* TRANSAKSI TERBARU */
        .transaction-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 32px 24px;
            min-height: 300px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .transaction-header h2 {
            font-size: 19px;
            color: #42230f;
        }

        .search-box {
            width: 180px;
            border: none;
            outline: none;
            font-size: 13px;
            padding: 8px;
            color: #42230f;
        }

        .search-box::placeholder {
            color: #999999;
        }

        .transaction-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .transaction-row {
            display: grid;
            grid-template-columns: 1fr 1.4fr 1fr 0.5fr;
            align-items: center;
            gap: 15px;
            padding: 20px 0;
            font-size: 14px;
        }

        .invoice {
            font-weight: bold;
            color: #42230f;
        }

        .customer {
            color: #999999;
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
            display: none;
            text-align: center;
            color: #999999;
            padding: 25px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .sidebar {
                width: 240px;
                padding: 20px 15px;
            }

            .logo img {
                width: 160px;
                height: 160px;
            }

            .menu-item {
                font-size: 15px;
            }

            .menu-icon {
                width: 45px;
                font-size: 28px;
            }

            .stats {
                gap: 12px;
            }

            .stat-value {
                font-size: 23px;
            }
        }

        @media (max-width: 700px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .logo {
                margin-bottom: 15px;
            }

            .logo img {
                width: 110px;
                height: 110px;
            }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }

            .menu-item {
                font-size: 13px;
                padding: 10px 5px;
                gap: 5px;
            }

            .menu-icon {
                width: 35px;
                font-size: 23px;
            }

            .main-content {
                padding: 20px 12px;
            }

            .header {
                margin-bottom: 20px;
            }

            .header h1 {
                font-size: 23px;
            }

            .dashboard-content {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                min-height: 130px;
            }

            .transaction-card {
                padding: 20px 12px;
            }

            .transaction-header {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 15px;
            }

            .search-box {
                width: 100%;
                border-bottom: 1px solid #dddddd;
            }

            .transaction-row {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                border-bottom: 1px solid #eeeeee;
                font-size: 12px;
            }

            .status {
                text-align: left;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <img
                src="{{ asset('images/logo kedai karo.png') }}"
                alt="Logo Kedai Karo"
            >
        </div>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard.kasir') }}"
               class="menu-item active">
                <span class="menu-icon">📊</span>
                Dashboard
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">💰</span>
                Transaksi
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">🍽️</span>
                Pesanan
            </a>

            <hr class="menu-divider">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="menu-item logout"
                    style="background:none; border:none; width:100%; cursor:pointer; text-align:left;"
                >
                    <span class="menu-icon">🚪</span>
                    Log Out
                </button>
            </form>

        </nav>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="header">

            <div>
                <h1>Dashboard Kasir</h1>
                <p>Selamat datang, {{ auth()->user()->name }}!</p>
            </div>

            <div class="profile">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

        </header>

        <section class="dashboard-content">

            <!-- STATISTIK -->
            <div class="stats">

                <div class="stat-card">

                    <div class="stat-label">
                        Total Penjualan Hari Ini
                    </div>

                    <div class="stat-value">
                        Rp 12.450.000
                    </div>

                    <div class="stat-change positive">
                        ↑ &nbsp;+12.5% dari kemarin
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-label">
                        Transaksi Hari Ini
                    </div>

                    <div class="stat-value">
                        124
                    </div>

                    <div class="stat-change positive">
                        ↑ &nbsp;+5 transaksi
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-label">
                        Pesanan Diproses
                    </div>

                    <div class="stat-value">
                        6
                    </div>

                    <div class="stat-change negative">
                        ↓ &nbsp;-2% performa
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

                    <div class="transaction-row">

                        <div class="invoice">INV-2023-001</div>
                        <div class="customer">Budi Santoso</div>
                        <div class="amount">Rp 450.000</div>
                        <div class="status paid">Lunas</div>

                    </div>

                    <div class="transaction-row">

                        <div class="invoice">INV-2023-002</div>
                        <div class="customer">Rina Wijaya</div>
                        <div class="amount">Rp 1.200.000</div>
                        <div class="status paid">Lunas</div>

                    </div>

                    <div class="transaction-row">

                        <div class="invoice">INV-2023-003</div>
                        <div class="customer">Andi Setiawan</div>
                        <div class="amount">Rp 890.000</div>
                        <div class="status unpaid">Belum bayar</div>

                    </div>

                </div>

                <div class="empty-message" id="emptyMessage">
                    Transaksi tidak ditemukan.
                </div>

            </div>

        </section>

    </main>

</div>

<!-- PENCARIAN TRANSAKSI -->
<script>
    const searchInput = document.getElementById('searchTransaction');
    const transactionRows = document.querySelectorAll('.transaction-row');
    const emptyMessage = document.getElementById('emptyMessage');

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase();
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
            visibleCount === 0 ? 'block' : 'none';

    });
</script>

</body>
</html>
