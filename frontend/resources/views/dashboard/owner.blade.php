
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Kedai Karo New</title>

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

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 245px;
            min-width: 245px;
            background: #ffffff;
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
            transition: 0.2s;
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

        /* ================= KONTEN UTAMA ================= */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 17px 8px;
        }

        /* ================= HEADER ================= */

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

        .header p {
            color: #ffffff;
            font-size: 12px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date {
            color: #ffffff;
            font-size: 11px;
            white-space: nowrap;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;
            border-left: 1px solid #ffffff;
            padding-left: 12px;
        }

        .profile-circle {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            font-weight: bold;
        }

        .profile-info {
            font-size: 11px;
            line-height: 1.5;
            color: #ffffff;
        }

        /* ================= AREA DASHBOARD ================= */

        .dashboard-content {
            background: #ffffff;
            border-radius: 5px;
            min-height: calc(100vh - 105px);
            padding: 14px;
        }

        /* ================= KARTU STATISTIK ================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
            align-items: stretch;
        }

        .stat-card {
            background: #f6f0ee;
            padding: 16px 12px;
            border-radius: 10px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.18);
            min-width: 0;
            min-height: 115px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-top {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .stat-icon {
            font-size: clamp(22px, 2.2vw, 30px);
            flex-shrink: 0;
            width: 34px;
            text-align: center;
        }

        .stat-top > div:last-child {
            min-width: 0;
        }

        .stat-label {
            font-size: clamp(10px, 1vw, 13px);
            margin-bottom: 4px;
            line-height: 1.4;
            white-space: normal;
        }

        .stat-value {
            font-size: clamp(16px, 1.7vw, 22px);
            font-weight: bold;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .stat-change {
            text-align: center;
            font-size: clamp(9px, 0.85vw, 11px);
            margin-top: 12px;
            line-height: 1.4;
        }

        .up {
            color: #16c7a2;
            font-weight: bold;
        }

        .down {
            color: #e04444;
            font-weight: bold;
        }

        .green {
            color: #22b83e;
        }

        /* ================= GRAFIK DAN MENU ================= */

        .middle-content {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(190px, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }

        .chart-card {
            background: #fcfbfa;
            padding: 16px 14px;
            min-width: 0;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chart-header h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .chart-header p {
            font-size: 10px;
            color: #888888;
        }

        .chart-tabs {
            display: flex;
            gap: 4px;
        }

        .chart-tabs button {
            padding: 7px 11px;
            border: none;
            background: #f5f1ef;
            color: #42230f;
            border-radius: 5px;
            font-size: 9px;
            cursor: pointer;
        }

        .chart-tabs button.active {
            background: #967b79;
            color: #ffffff;
        }

        .chart-area {
            margin-top: 12px;
            width: 100%;
            overflow: hidden;
        }

        .chart-area svg {
            width: 100%;
            height: auto;
            display: block;
        }

        /* ================= MENU TERLARIS ================= */

        .best-menu {
            background: #eee5e0;
            padding: 12px 10px;
            border-radius: 5px;
            min-width: 0;
        }

        .best-menu h3 {
            text-align: center;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .best-menu-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            min-width: 0;
        }

        .rank {
            width: 25px;
            height: 25px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #92745c;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .food-image {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            background: #ffffff;
            border-radius: 7px;
            overflow: hidden;
        }

        .food-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .food-name {
            font-size: 12px;
            min-width: 0;
        }

        /* ================= TABEL PESANAN ================= */

        .orders-card {
            background: #fcfbfa;
            padding: 13px 12px;
        }

        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .orders-header h3 {
            font-size: 14px;
        }

        .orders-header a {
            font-size: 10px;
            color: #92745c;
            text-decoration: none;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            min-width: 430px;
        }

        th {
            background: #f0ecea;
            padding: 9px 7px;
            text-align: left;
        }

        td {
            padding: 9px 7px;
            border-bottom: 1px solid #eeeeee;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 9px;
        }

        .processing {
            background: #fff0cc;
            color: #a87516;
        }

        .completed {
            background: #d9f2e4;
            color: #23834d;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 1050px) {

            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .stat-card {
                min-height: 105px;
            }

            .middle-content {
                grid-template-columns: minmax(0, 1.7fr) minmax(170px, 1fr);
            }
        }

        @media (max-width: 750px) {

            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 12px;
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
                gap: 5px;
            }

            .menu-item {
                font-size: 12px;
                padding: 8px 5px;
            }

            .menu-icon {
                width: 30px;
                font-size: 20px;
            }

            .main-content {
                padding: 15px 10px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
                padding: 10px 5px 18px;
            }

            .header h1 {
                font-size: 25px;
            }

            .header-right {
                flex-wrap: wrap;
            }

            .dashboard-content {
                padding: 12px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                min-height: 100px;
            }

            .middle-content {
                grid-template-columns: 1fr;
            }

            .chart-card {
                padding: 12px;
            }

            .best-menu {
                padding: 15px;
            }

            .best-menu-item {
                margin-bottom: 12px;
            }
        }

        @media (max-width: 400px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .header-right {
                flex-wrap: wrap;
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

            <a href="{{ route('dashboard.owner') }}"
               class="menu-item active">
                <span class="menu-icon">📊</span>
                Dashboard
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">🍽️</span>
                Kelola Menu & Harga
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">📦</span>
                Kelola Stok
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">📱</span>
                Kelola QR Meja
            </a>

            <hr class="menu-divider">

            <a href="#" class="menu-item">
                <span class="menu-icon">📋</span>
                Laporan
            </a>

            <hr class="menu-divider">

            <a href="#" class="menu-item">
                <span class="menu-icon">⚙️</span>
                Pengaturan
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="menu-item logout"
                    style="background:none; border:none; width:100%; cursor:pointer; text-align:left;">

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
                <h1>Dashboard</h1>
                <p>Selamat datang di sistem admin Kedai Karo New!</p>
            </div>

            <div class="header-right">

                <div class="date">
                    📅 {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>

                <div class="profile">

                    <div class="profile-circle">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="profile-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <br>
                        <span>Owner</span>
                    </div>

                </div>

            </div>

        </header>

        <section class="dashboard-content">

            <!-- KARTU STATISTIK -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🛍️</div>
                        <div>
                            <div class="stat-label">Total Pesanan Hari Ini</div>
                            <div class="stat-value">157</div>
                        </div>
                    </div>

                    <div class="stat-change">
                        <span class="up">↑ 10%</span> dari kemarin
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">💳</div>
                        <div>
                            <div class="stat-label">Pendapatan Hari Ini</div>
                            <div class="stat-value green">Rp 3.459.000</div>
                        </div>
                    </div>

                    <div class="stat-change">
                        <span class="up">↑ 7%</span> dari kemarin
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🕒</div>
                        <div>
                            <div class="stat-label">Pesanan Diproses</div>
                            <div class="stat-value">6</div>
                        </div>
                    </div>

                    <div class="stat-change">
                        <span class="down">↓ 2%</span> dari kemarin
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🍴</div>
                        <div>
                            <div class="stat-label">Menu Tersedia</div>
                            <div class="stat-value">18</div>
                        </div>
                    </div>

                    <div class="stat-change">
                        = 0% dari kemarin
                    </div>
                </div>

            </div>

            <!-- GRAFIK DAN MENU TERLARIS -->
            <div class="middle-content">

                <!-- GRAFIK PENJUALAN -->
                <div class="chart-card">

                    <div class="chart-header">

                        <div>
                            <h3>Grafik Penjualan</h3>
                            <p>Pendapatan 7 Hari Terakhir</p>
                        </div>

                        <div class="chart-tabs">
                            <button class="active">7 Hari</button>
                            <button>30 Hari</button>
                            <button>Custom</button>
                        </div>

                    </div>

                    <div class="chart-area">

                        <svg viewBox="0 0 650 260"
                             xmlns="http://www.w3.org/2000/svg">

                            <defs>
                                <linearGradient id="areaColor"
                                    x1="0" y1="0" x2="0" y2="1">

                                    <stop offset="0%"
                                        stop-color="#b58e91"
                                        stop-opacity="0.35"/>

                                    <stop offset="100%"
                                        stop-color="#b58e91"
                                        stop-opacity="0.02"/>

                                </linearGradient>
                            </defs>

                            <g stroke="#e8e5e3" stroke-width="1">
                                <line x1="50" y1="30" x2="630" y2="30"/>
                                <line x1="50" y1="80" x2="630" y2="80"/>
                                <line x1="50" y1="130" x2="630" y2="130"/>
                                <line x1="50" y1="180" x2="630" y2="180"/>
                                <line x1="50" y1="220" x2="630" y2="220"/>
                            </g>

                            <g fill="#888" font-size="11">
                                <text x="5" y="34">4 jt</text>
                                <text x="5" y="84">3 jt</text>
                                <text x="5" y="134">2 jt</text>
                                <text x="5" y="184">1 jt</text>
                                <text x="15" y="224">0</text>
                            </g>

                            <path
                                d="M50 185 L145 145 L240 175 L335 145 L430 125 L525 145 L625 80 L625 220 L50 220 Z"
                                fill="url(#areaColor)"
                            />

                            <polyline
                                points="50,185 145,145 240,175 335,145 430,125 525,145 625,80"
                                fill="none"
                                stroke="#987b7d"
                                stroke-width="3"
                            />

                            <g fill="#987b7d">
                                <circle cx="50" cy="185" r="4"/>
                                <circle cx="145" cy="145" r="4"/>
                                <circle cx="240" cy="175" r="4"/>
                                <circle cx="335" cy="145" r="4"/>
                                <circle cx="430" cy="125" r="4"/>
                                <circle cx="525" cy="145" r="4"/>
                                <circle cx="625" cy="80" r="4"/>
                            </g>

                            <g fill="#888" font-size="10" text-anchor="middle">
                                <text x="50" y="245">28 Agu</text>
                                <text x="145" y="245">29 Agu</text>
                                <text x="240" y="245">30 Agu</text>
                                <text x="335" y="245">31 Agu</text>
                                <text x="430" y="245">1 Sep</text>
                                <text x="525" y="245">2 Sep</text>
                                <text x="625" y="245">3 Sep</text>
                            </g>

                        </svg>

                    </div>

                </div>

                <!-- MENU TERLARIS -->
                <div class="best-menu">

                    <h3>Menu Terlaris</h3>

                    <div class="best-menu-item">
                        <div class="rank">1</div>
                        <div class="food-image"></div>
                        <div class="food-name">Mie Gomak</div>
                    </div>

                    <div class="best-menu-item">
                        <div class="rank">2</div>
                        <div class="food-image"></div>
                        <div class="food-name">Soto Medan</div>
                    </div>

                    <div class="best-menu-item">
                        <div class="rank">3</div>
                        <div class="food-image"></div>
                        <div class="food-name">Ayam Gulai</div>
                    </div>

                    <div class="best-menu-item">
                        <div class="rank">4</div>
                        <div class="food-image"></div>
                        <div class="food-name">Ikan Arsik Mas</div>
                    </div>

                </div>

            </div>

            <!-- PESANAN TERBARU -->
            <div class="orders-card">

                <div class="orders-header">
                    <h3>Pesanan Terbaru</h3>
                    <a href="#">Lihat Semua</a>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Waktu</th>
                                <th>Meja</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>#P00128</td>
                                <td>10:24</td>
                                <td>Meja 5</td>
                                <td>Rp45.000</td>
                                <td>
                                    <span class="status processing">Diproses</span>
                                </td>
                            </tr>

                            <tr>
                                <td>#P00127</td>
                                <td>10:17</td>
                                <td>Meja 3</td>
                                <td>Rp62.000</td>
                                <td>
                                    <span class="status processing">Diproses</span>
                                </td>
                            </tr>

                            <tr>
                                <td>#P00126</td>
                                <td>10:03</td>
                                <td>Meja 8</td>
                                <td>Rp37.000</td>
                                <td>
                                    <span class="status completed">Selesai</span>
                                </td>
                            </tr>

                            <tr>
                                <td>#P00125</td>
                                <td>09:50</td>
                                <td>Meja 2</td>
                                <td>Rp88.000</td>
                                <td>
                                    <span class="status completed">Selesai</span>
                                </td>
                            </tr>

                            <tr>
                                <td>#P00124</td>
                                <td>09:32</td>
                                <td>Meja 6</td>
                                <td>Rp54.000</td>
                                <td>
                                    <span class="status completed">Selesai</span>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
