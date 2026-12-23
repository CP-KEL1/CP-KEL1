
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - KEDAI KARO</title>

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

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 17px 8px;
        }

        /* HEADER */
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

        /* AREA KONTEN */
        .content {
            background: white;
            border-radius: 5px;
            min-height: calc(100vh - 105px);
            padding: 22px;
        }

        /* NOTIFIKASI */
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

        /* FILTER PERIODE */
        .filter-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 15px;
        }

        .filter-title {
            font-size: 14px;
            font-weight: bold;
        }

        .period-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .period-button {
            display: inline-block;
            text-decoration: none;
            padding: 10px 17px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            color: #42230f;
            font-size: 12px;
            background: white;
        }

        .period-button:hover,
        .period-button.active {
            background: #76513b;
            color: white;
            border-color: #76513b;
        }

        /* TOMBOL EXPORT */
        .export-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .export-description {
            font-size: 12px;
            color: #806c5d;
        }

        .export-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .export-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 17px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 12px;
            font-weight: bold;
            transition: 0.2s;
        }

        .excel-button {
            background: #23834d;
        }

        .excel-button:hover {
            background: #176438;
        }

        .pdf-button {
            background: #d94b4b;
        }

        .pdf-button:hover {
            background: #b93636;
        }

        /* KARTU STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #f6f0ee;
            padding: 18px 15px;
            border-radius: 10px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.15);
            min-height: 125px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-top {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-icon {
            font-size: 29px;
            width: 38px;
            flex-shrink: 0;
            text-align: center;
        }

        .stat-label {
            font-size: 12px;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 19px;
            font-weight: bold;
            word-break: break-word;
        }

        .stat-description {
            font-size: 10px;
            text-align: center;
            margin-top: 12px;
            color: #806c5d;
        }

        .revenue {
            color: #23834d;
        }

        .transactions {
            color: #76513b;
        }

        .average {
            color: #c58a27;
        }

        .best-menu {
            color: #76513b;
            font-size: 15px;
        }

        /* JUDUL SECTION */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .section-header h3 {
            font-size: 18px;
        }

        .section-description {
            font-size: 11px;
            color: #806c5d;
            margin-top: 5px;
        }

        /* GRAFIK */
        .chart-card {
            background: #fcfbfa;
            border-radius: 5px;
            padding: 16px 14px;
            margin-bottom: 12px;
            width: 100%;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }

        .chart-header h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .chart-header p {
            font-size: 10px;
            color: #888;
        }

        .chart-filter {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .chart-filter a {
            text-decoration: none;
            color: #42230f;
            background: #f5f1ef;
            border: none;
            border-radius: 5px;
            padding: 7px 12px;
            font-size: 10px;
        }

        .chart-filter a.active,
        .chart-filter a:hover {
            background: #987b7d;
            color: white;
        }

        /* AREA SVG */
        .chart-area {
            margin-top: 8px;
            width: 100%;
            overflow: hidden;
        }

        .chart-area svg {
            width: 100%;
            height: auto;
            max-height: 260px;
            display: block;
        }

        .chart-empty {
            text-align: center;
            color: #806c5d;
            font-size: 13px;
            padding: 30px;
        }

        /* FORM TANGGAL */
        .custom-date-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 6px;
            padding: 14px 16px;
            margin-bottom: 22px;
        }

        .custom-form {
            display: flex;
            align-items: end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .custom-form label {
            display: block;
            font-size: 11px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .custom-form input {
            padding: 9px;
            border: 1px solid #d8c8bc;
            border-radius: 5px;
            color: #42230f;
            background: white;
            min-width: 125px;
        }

        .brown-button {
            background: #76513b;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .brown-button:hover {
            background: #5d3d2c;
        }

        /* INFORMASI */
        .report-info {
            background: #f8f4f1;
            border-left: 4px solid #a18e87;
            padding: 13px;
            border-radius: 5px;
            color: #806c5d;
            font-size: 11px;
            line-height: 1.7;
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .stats {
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

            .main-content {
                padding: 12px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-right {
                flex-wrap: wrap;
            }

            .content {
                padding: 14px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .filter-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .export-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .chart-card {
                padding: 12px;
            }

            .chart-area svg {
                max-height: 220px;
            }
        }

        @media(max-width: 400px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .period-options {
                width: 100%;
            }

            .period-button {
                flex: 1;
                text-align: center;
            }

            .export-buttons {
                width: 100%;
                flex-direction: column;
            }

            .export-button {
                width: 100%;
            }

            .custom-form {
                flex-direction: column;
                align-items: stretch;
            }

            .custom-form input {
                width: 100%;
            }

            .brown-button {
                width: 100%;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.owner-sidebar', ['active' => 'reports'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        @include('partials.panel-header', [
            'title' => 'Laporan',
            'subtitle' => 'Pantau dan analisis laporan penjualan KEDAI KARO.',
            'role' => 'owner',
        ])

        <!-- ISI HALAMAN -->
        <section class="content kk-page-surface">

            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FILTER PERIODE -->
            <div class="filter-panel">

                <div class="filter-title">
                    📅 Filter Periode Laporan
                </div>

                <div class="period-options">

                    <a href="{{ route('reports.index', ['period' => 'today', 'chart' => $chartPeriod]) }}"
                       class="period-button {{ $period == 'today' ? 'active' : '' }}">
                        Hari Ini
                    </a>

                    <a href="{{ route('reports.index', ['period' => 'week', 'chart' => $chartPeriod]) }}"
                       class="period-button {{ $period == 'week' ? 'active' : '' }}">
                        Minggu Ini
                    </a>

                    <a href="{{ route('reports.index', ['period' => 'month', 'chart' => $chartPeriod]) }}"
                       class="period-button {{ $period == 'month' ? 'active' : '' }}">
                        Bulan Ini
                    </a>

                </div>

            </div>

            <!-- TOMBOL EXPORT -->
            <div class="export-panel">

                <div class="export-description">
                    📥 Unduh laporan penjualan sesuai filter yang dipilih.
                </div>

                <div class="export-buttons">

                    <a href="{{ route('reports.export.excel', request()->query()) }}"
                       class="export-button excel-button">
                        📊 Export Excel
                    </a>

                    <a href="{{ route('reports.export.pdf', request()->query()) }}"
                       class="export-button pdf-button">
                        📄 Export PDF
                    </a>

                </div>

            </div>

            <!-- RINGKASAN LAPORAN -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">💰</div>
                        <div>
                            <div class="stat-label">Total Pendapatan</div>
                            <div class="stat-value revenue">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-description">
                        Pendapatan dari pembayaran berhasil
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🧾</div>
                        <div>
                            <div class="stat-label">Total Transaksi</div>
                            <div class="stat-value transactions">
                                {{ number_format($totalTransactions, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-description">
                        Jumlah transaksi berhasil
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">📈</div>
                        <div>
                            <div class="stat-label">Rata-rata Transaksi</div>
                            <div class="stat-value average">
                                Rp {{ number_format($averageTransaction, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-description">
                        Rata-rata nilai setiap transaksi
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🍽️</div>
                        <div>
                            <div class="stat-label">Menu Terlaris</div>
                            <div class="stat-value best-menu">
                                {{ $bestMenu->name ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-description">
                        @if($bestMenu)
                            Terjual {{ number_format($bestMenu->total_sold, 0, ',', '.') }} porsi
                        @else
                            Belum ada penjualan
                        @endif
                    </div>
                </div>

            </div>

            <!-- KOTAK GRAFIK -->
            <div class="chart-card">

                <div class="chart-header">

                    <div>
                        <h3>Grafik Penjualan</h3>
                        <p>Pendapatan berdasarkan periode yang dipilih</p>
                    </div>

                    <div class="chart-filter">

                        <a href="{{ route('reports.index', ['period' => $period, 'chart' => '7']) }}"
                           class="{{ $chartPeriod == '7' ? 'active' : '' }}">
                            7 Hari
                        </a>

                        <a href="{{ route('reports.index', ['period' => $period, 'chart' => '30']) }}"
                           class="{{ $chartPeriod == '30' ? 'active' : '' }}">
                            30 Hari
                        </a>

                        <a href="#custom-date">
                            Custom
                        </a>

                    </div>

                </div>

                <!-- GRAFIK GARIS -->
                <div class="chart-area">

                    @php
                        $chartData = collect($salesChart)->values();

                        $chartMax = max(
                            1000000,
                            ($chartData->max('total') ?: 0) * 1.2
                        );

                        $chartCount = $chartData->count();

                        $chartPoints = $chartData->map(
                            function ($item, $index) use ($chartMax, $chartCount) {
                                $x = $chartCount > 1
                                    ? 50 + ($index * (575 / ($chartCount - 1)))
                                    : 337.5;

                                $y = 220 - (($item['total'] / $chartMax) * 190);

                                return [
                                    'x' => $x,
                                    'y' => $y,
                                    'label' => $item['label'],
                                    'total' => $item['total'],
                                ];
                            }
                        );

                        $polylinePoints = $chartPoints
                            ->map(fn($point) => $point['x'] . ',' . $point['y'])
                            ->implode(' ');

                        $areaPath = '';

                        if ($chartPoints->isNotEmpty()) {
                            $areaPath = 'M' . $chartPoints->first()['x'] . ' ' .
                                $chartPoints->first()['y'] . ' ';

                            foreach ($chartPoints->skip(1) as $point) {
                                $areaPath .= 'L' . $point['x'] . ' ' . $point['y'] . ' ';
                            }

                            $areaPath .= 'L' . $chartPoints->last()['x'] . ' 220 ';
                            $areaPath .= 'L' . $chartPoints->first()['x'] . ' 220 Z';
                        }
                    @endphp

                    @if($chartPoints->isNotEmpty())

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

                            <!-- GARIS HORIZONTAL -->
                            <g stroke="#e8e5e3" stroke-width="1">
                                <line x1="50" y1="30" x2="630" y2="30"/>
                                <line x1="50" y1="80" x2="630" y2="80"/>
                                <line x1="50" y1="130" x2="630" y2="130"/>
                                <line x1="50" y1="180" x2="630" y2="180"/>
                                <line x1="50" y1="220" x2="630" y2="220"/>
                            </g>

                            <!-- LABEL NOMINAL -->
                            <g fill="#888" font-size="11">
                                @for ($i = 0; $i <= 4; $i++)
                                    <text x="5" y="{{ 34 + ($i * 47.5) }}">
                                        {{ $i == 4
                                            ? '0'
                                            : number_format($chartMax * (4 - $i) / 4 / 1000000, 1, ',', '.') . ' jt'
                                        }}
                                    </text>
                                @endfor
                            </g>

                            <!-- AREA TRANSPARAN -->
                            <path
                                d="{{ $areaPath }}"
                                fill="url(#areaColor)"
                            />

                            <!-- GARIS GRAFIK -->
                            @if($chartPoints->count() > 1)
                                <polyline
                                    points="{{ $polylinePoints }}"
                                    fill="none"
                                    stroke="#987b7d"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            @endif

                            <!-- TITIK GRAFIK -->
                            <g fill="#987b7d">
                                @foreach($chartPoints as $point)
                                    <circle
                                        cx="{{ $point['x'] }}"
                                        cy="{{ $point['y'] }}"
                                        r="4"
                                    >
                                        <title>
                                            {{ $point['label'] }}:
                                            Rp{{ number_format($point['total'], 0, ',', '.') }}
                                        </title>
                                    </circle>
                                @endforeach
                            </g>

                            <!-- LABEL TANGGAL -->
                            <g fill="#888" font-size="10" text-anchor="middle">
                                @foreach($chartPoints as $point)
                                    <text
                                        x="{{ $point['x'] }}"
                                        y="245"
                                    >
                                        {{ $point['label'] }}
                                    </text>
                                @endforeach
                            </g>

                        </svg>

                    @else

                        <div class="chart-empty">
                            Belum ada data penjualan.
                        </div>

                    @endif

                </div>

            </div>

            <!-- FORM TANGGAL DI BAWAH GRAFIK -->
            <div id="custom-date" class="custom-date-panel">

                <form action="{{ route('reports.index') }}"
                      method="GET"
                      class="custom-form">

                    <input type="hidden" name="period" value="{{ $period }}">
                    <input type="hidden" name="chart" value="custom">

                    <div>
                        <label for="start_date">Tanggal Awal</label>

                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            required
                        >
                    </div>

                    <div>
                        <label for="end_date">Tanggal Akhir</label>

                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            value="{{ request('end_date') }}"
                            required
                        >
                    </div>

                    <button type="submit" class="brown-button">
                        Terapkan
                    </button>

                </form>

            </div>

            <!-- INFORMASI -->
            <div class="report-info">

                <strong>Informasi Laporan</strong><br>

                1. Pendapatan dihitung berdasarkan transaksi dengan status Berhasil.<br>
                2. Total transaksi merupakan jumlah pembayaran berhasil.<br>
                3. Rata-rata transaksi dihitung dari total pendapatan dibagi jumlah transaksi.<br>
                4. Menu terlaris dihitung berdasarkan jumlah menu yang terjual dari pesanan yang sudah dibayar.<br>
                5. Grafik menampilkan pendapatan harian sesuai periode yang dipilih.

            </div>

        </section>

    </main>

</div>

</body>
</html>
