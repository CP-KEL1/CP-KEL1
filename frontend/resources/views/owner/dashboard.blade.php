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

        /* ================= AI STOCK DEMAND PREDICTION ================= */

        .ai-forecast-card {
            background: #fffdfb;
            border: 1px solid #eadfd9;
            border-radius: 10px;
            padding: 18px 16px;
            margin-bottom: 20px;
            box-shadow: 0 3px 8px rgba(66, 35, 15, 0.06);
        }

        .ai-forecast-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .ai-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 4px;
        }

        .ai-title-row h3 {
            font-size: 16px;
            color: #42230f;
        }

        .ai-method-badge {
            display: inline-block;
            background: #f3eae5;
            color: #76513b;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 9px;
            border-radius: 999px;
        }

        .ai-forecast-subtitle {
            font-size: 11px;
            color: #7a665a;
        }

        .ai-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .ai-horizon-btn {
            padding: 6px 11px;
            border-radius: 6px;
            font-size: 11px;
            text-decoration: none;
            background: #f4eeea;
            color: #42230f;
            font-weight: bold;
        }

        .ai-horizon-btn.active {
            background: #76513b;
            color: #ffffff;
        }

        .ai-stock-link {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            text-decoration: none;
            background: #efe6e1;
            color: #42230f;
            font-weight: bold;
            margin-left: 4px;
        }

        .ai-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .ai-kpi {
            background: #f7f1ee;
            border-radius: 8px;
            padding: 12px 14px;
            border-left: 4px solid #76513b;
        }

        .ai-kpi.kritis {
            background: #fff3f4;
            border-left-color: #e84d5b;
        }

        .ai-kpi.waspada {
            background: #fff8ea;
            border-left-color: #d99b1e;
        }

        .ai-kpi-label {
            font-size: 11px;
            color: #6f5b4f;
            margin-bottom: 4px;
        }

        .ai-kpi-value {
            font-size: 20px;
            font-weight: bold;
            color: #42230f;
        }

        .ai-kpi.kritis .ai-kpi-value {
            color: #c92f3c;
        }

        .ai-kpi.waspada .ai-kpi-value {
            color: #a87010;
        }

        .ai-info-banner {
            background: #fff7e6;
            border: 1px solid #f2d8a7;
            color: #7c5210;
            border-radius: 7px;
            padding: 10px 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .ai-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 720px;
        }

        .ai-table th {
            background: #f4eeea;
            color: #42230f;
            padding: 10px 9px;
            text-align: left;
            font-size: 11px;
        }

        .ai-table td {
            padding: 10px 9px;
            border-bottom: 1px solid #efe7e2;
            vertical-align: middle;
        }

        .ai-ingredient-hint {
            display: block;
            font-size: 10px;
            color: #857165;
            margin-top: 3px;
        }

        .ai-status-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .ai-status-kritis {
            background: #fde2e4;
            color: #b8323e;
        }

        .ai-status-waspada {
            background: #fff0cc;
            color: #9e6b12;
        }

        .ai-status-aman {
            background: #d9f2e4;
            color: #20763f;
        }

        .ai-disclaimer {
            margin-top: 10px;
            font-size: 11px;
            color: #7d6b61;
            background: #f8f4f1;
            border-radius: 6px;
            padding: 8px 11px;
        }

        @media (max-width: 750px) {
            .ai-kpi-grid {
                grid-template-columns: 1fr;
            }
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
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.owner-sidebar', ['active' => 'dashboard'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        @include('partials.panel-header', [
            'title' => 'Dashboard',
            'subtitle' => 'Selamat datang di sistem admin Kedai Karo New!',
            'role' => 'owner',
        ])

        <section class="dashboard-content kk-page-surface">

            
            <!-- KARTU STATISTIK -->
            <div class="stats">

                <!-- Total Pesanan -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🛍️</div>
                        <div>
                            <div class="stat-label">Total Pesanan Hari Ini</div>
                            <div class="stat-value">
                                {{ number_format($totalOrders, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-change">
                        Total pesanan hari ini
                    </div>
                </div>

                <!-- Pendapatan -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">💳</div>
                        <div>
                            <div class="stat-label">Pendapatan Hari Ini</div>
                            <div class="stat-value green">
                                Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-change">
                        Total transaksi berhasil hari ini
                    </div>
                </div>

                <!-- Pesanan Diproses -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🕒</div>
                        <div>
                            <div class="stat-label">Pesanan Diproses</div>
                            <div class="stat-value">
                                {{ number_format($processingOrders, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-change">
                        Pesanan yang sedang diproses
                    </div>
                </div>

                <!-- Menu Tersedia -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🍴</div>
                        <div>
                            <div class="stat-label">Menu Tersedia</div>
                            <div class="stat-value">
                                {{ number_format($availableMenus, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="stat-change">
                        Jumlah menu yang tersedia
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
                <a href="{{ route('reports.index', ['chart' => '7']) }}" style="padding:7px 11px;background:#967b79;color:#fff;border-radius:5px;font-size:9px;text-decoration:none;">7 Hari</a>
                <a href="{{ route('reports.index', ['chart' => '30']) }}" style="padding:7px 11px;background:#f5f1ef;color:#42230f;border-radius:5px;font-size:9px;text-decoration:none;">30 Hari</a>
                <a href="{{ route('reports.index') }}#custom-date" style="padding:7px 11px;background:#f5f1ef;color:#42230f;border-radius:5px;font-size:9px;text-decoration:none;">Custom</a>
            </div>
        </div>

        <div class="chart-area">

            @php
                $chartMax = max(
                    1000000,
                    (collect($salesChart)->max('total') ?: 0) * 1.2
                );

                $chartPoints = collect($salesChart)->values()->map(
                    function ($item, $index) use ($chartMax) {
                        $x = 50 + ($index * (575 / 6));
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

                $areaPath = 'M' . $chartPoints->first()['x'] . ' ' .
                    $chartPoints->first()['y'] . ' ';

                foreach ($chartPoints->skip(1) as $point) {
                    $areaPath .= 'L' . $point['x'] . ' ' . $point['y'] . ' ';
                }

                $areaPath .= 'L625 220 L50 220 Z';
            @endphp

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
                    @for ($i = 0; $i <= 4; $i++)
                        <text x="5" y="{{ 34 + ($i * 47.5) }}">
                            {{ $i == 4 ? '0' : number_format($chartMax * (4 - $i) / 4 / 1000000, 1, ',', '.') . ' jt' }}
                        </text>
                    @endfor
                </g>

                <path
                    d="{{ $areaPath }}"
                    fill="url(#areaColor)"
                />

                <polyline
                    points="{{ $polylinePoints }}"
                    fill="none"
                    stroke="#987b7d"
                    stroke-width="3"
                />

                <g fill="#987b7d">
                    @foreach ($chartPoints as $point)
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

                <g fill="#888" font-size="10" text-anchor="middle">
                    @foreach ($chartPoints as $point)
                        <text
                            x="{{ $point['x'] }}"
                            y="245"
                        >{{ $point['label'] }}</text>
                    @endforeach
                </g>

            </svg>

        </div>

    </div>

                <!-- MENU TERLARIS -->
<div class="best-menu">

    <h3>Menu Terlaris</h3>

    @forelse ($bestMenus as $index => $menu)
        <div class="best-menu-item">

            <div class="rank">{{ $index + 1 }}</div>

            <div class="food-image">
                @if ($menu->image_path)
                    <img
                        src="{{ asset('storage/' . $menu->image_path) }}"
                        alt="{{ $menu->name }}"
                    >
                @endif
            </div>

            <div class="food-name">
                <strong>{{ $menu->name }}</strong>
                <br>
                <small>{{ $menu->total_sold }} terjual</small>
            </div>

        </div>
    @empty
        <p style="text-align: center; font-size: 12px; color: #888;">
            Belum ada data penjualan.
        </p>
    @endforelse

</div>
</div>

            <!-- AI STOCK DEMAND PREDICTION (SRS F16) -->
            @php
                $aiHorizon = $stockPrediction['horizon_days'] ?? 7;
                $aiSummary = $stockPrediction['summary'] ?? [];
                $aiPredictions = array_slice($stockPrediction['predictions'] ?? [], 0, 8);
            @endphp
            <div class="ai-forecast-card">
                <div class="ai-forecast-header">
                    <div>
                        <div class="ai-title-row">
                            <h3>🤖 AI Stock Demand Prediction</h3>
                            <span class="ai-method-badge">{{ $stockPrediction['method_label'] ?? 'Weighted Moving Average' }}</span>
                        </div>
                        <p class="ai-forecast-subtitle">
                            Perkiraan kebutuhan menu &amp; bahan baku untuk {{ $aiHorizon }} hari ke depan berdasarkan {{ $stockPrediction['historical_orders_count'] ?? 0 }} pesanan historis (14 hari terakhir).
                        </p>
                    </div>

                    <div class="ai-controls">
                        @foreach([3, 7, 14] as $days)
                            <a href="{{ route('dashboard.owner', ['forecast_days' => $days]) }}"
                               class="ai-horizon-btn {{ (int) $aiHorizon === $days ? 'active' : '' }}">
                                {{ $days }} Hari
                            </a>
                        @endforeach

                        <a href="{{ route('stock.index') }}" class="ai-stock-link">
                            📦 Kelola Stok
                        </a>
                    </div>
                </div>

                <div class="ai-kpi-grid">
                    <div class="ai-kpi kritis">
                        <div class="ai-kpi-label">Perlu Segera Restok</div>
                        <div class="ai-kpi-value">{{ $aiSummary['critical_count'] ?? 0 }} menu</div>
                    </div>
                    <div class="ai-kpi waspada">
                        <div class="ai-kpi-label">Perlu Persiapan</div>
                        <div class="ai-kpi-value">{{ $aiSummary['warning_count'] ?? 0 }} menu</div>
                    </div>
                    <div class="ai-kpi">
                        <div class="ai-kpi-label">Estimasi Permintaan ({{ $aiHorizon }} Hari)</div>
                        <div class="ai-kpi-value">{{ number_format($aiSummary['total_predicted_units'] ?? 0, 0, ',', '.') }} porsi</div>
                    </div>
                </div>

                @if(!($stockPrediction['data_sufficient'] ?? false))
                    <div class="ai-info-banner">
                        ℹ️ Data historis transaksi masih terbatas ({{ $stockPrediction['historical_orders_count'] ?? 0 }} pesanan dalam 14 hari terakhir). Prediksi ditampilkan sebagai estimasi awal dan akan semakin akurat seiring bertambahnya transaksi.
                    </div>
                @endif

                <div class="table-wrapper">
                    <table class="ai-table">
                        <thead>
                            <tr>
                                <th>Menu &amp; Estimasi Bahan Baku</th>
                                <th>Stok Saat Ini</th>
                                <th>Histori 14 Hari</th>
                                <th>Prediksi ({{ $aiHorizon }} Hari)</th>
                                <th>Estimasi Habis</th>
                                <th>Saran Restok</th>
                                <th>Status AI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aiPredictions as $pred)
                                <tr>
                                    <td>
                                        <strong>{{ $pred['name'] }}</strong>
                                        <span class="ai-ingredient-hint">Bahan: {{ $pred['ingredient_hint'] }}</span>
                                    </td>
                                    <td><strong>{{ number_format($pred['current_stock'], 0, ',', '.') }}</strong></td>
                                    <td>
                                        {{ number_format($pred['sold_in_period'], 0, ',', '.') }} terjual
                                        @if($pred['trend'] === 'up')
                                            <span style="color:#20763f;font-weight:bold;" title="Tren naik">↑</span>
                                        @elseif($pred['trend'] === 'down')
                                            <span style="color:#b8323e;font-weight:bold;" title="Tren turun">↓</span>
                                        @else
                                            <span style="color:#88776e;" title="Stabil">→</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($pred['predicted_demand'], 0, ',', '.') }} porsi</td>
                                    <td>
                                        @if($pred['days_remaining'] === null)
                                            <span style="color:#7d6b61;">Belum ada demand</span>
                                        @elseif($pred['days_remaining'] <= 0)
                                            <span style="color:#b8323e;font-weight:bold;">Habis</span>
                                        @else
                                            ± {{ $pred['days_remaining'] }} hari
                                        @endif
                                    </td>
                                    <td>
                                        @if($pred['recommended_restock'] > 0)
                                            <strong style="color:#76513b;">+{{ number_format($pred['recommended_restock'], 0, ',', '.') }}</strong>
                                        @else
                                            <span style="color:#20763f;">Cukup</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="ai-status-pill ai-status-{{ $pred['status'] }}">
                                            {{ $pred['status_label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align:center;padding:20px;color:#88776e;">
                                        Belum ada data menu untuk diprediksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="ai-disclaimer">
                    {{ $stockPrediction['disclaimer'] ?? 'Hasil prediksi AI merupakan perkiraan berbasis data historis transaksi untuk mendukung keputusan Owner, bukan jumlah stok pasti.' }}
                </div>
            </div>

            <!-- PESANAN TERBARU -->
            <div class="orders-card">

                <div class="orders-header">
                    <h3>Pesanan Terbaru</h3>
                    <a href="{{ route('reports.index') }}">Lihat Laporan</a>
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
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($order->ordered_at)->format('H:i') }}
                                    </td>

                                    <td>
                                        {{ $order->table_number
                                            ? 'Meja ' . $order->table_number
                                            : '-' }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span
                                            style="
                                                display: inline-block;
                                                padding: 5px 12px;
                                                border-radius: 20px;
                                                font-size: 12px;
                                                background:
                                                {{ strtolower($order->order_status) === 'selesai'
                                                    ? '#d1fae5'
                                                    : (strtolower($order->order_status) === 'diproses'
                                                        ? '#fef3c7'
                                                        : '#f3f4f6') }};
                                                color:
                                                {{ strtolower($order->order_status) === 'selesai'
                                                    ? '#047857'
                                                    : (strtolower($order->order_status) === 'diproses'
                                                        ? '#92400e'
                                                        : '#374151') }};
                                            "
                                        >
                                            {{ $order->order_status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 25px;">
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
