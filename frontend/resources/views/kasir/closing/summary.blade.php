<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Closing Kasir - KEDAI KARO</title>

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
            min-height: 100vh;
            padding: 24px 16px;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        .alert-success {
            background: #e7f6ed;
            color: #1f7443;
            border: 1px solid #b7e2c7;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .report-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 30px 28px;
            box-shadow: 0 12px 30px rgba(45, 22, 10, 0.2);
        }

        .report-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 2px dashed #e2d4ca;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand img {
            width: 58px;
            height: 58px;
            object-fit: contain;
            border-radius: 8px;
        }

        .brand h1 {
            font-size: 20px;
            color: #42230f;
            margin-bottom: 3px;
        }

        .brand p {
            font-size: 12px;
            color: #7b6659;
        }

        .shift-tag {
            background: #f5ece6;
            color: #5a3826;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            background: #faf6f3;
            border: 1px solid #ece0d7;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-size: 12.5px;
        }

        .meta-item span {
            display: block;
            color: #8c7b71;
            font-size: 11px;
            margin-bottom: 3px;
        }

        .meta-item strong {
            color: #42230f;
        }

        .recon-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .recon-table td {
            padding: 10px 4px;
            border-bottom: 1px solid #f2eae4;
            font-variant-numeric: tabular-nums;
        }

        .recon-table td:last-child {
            text-align: right;
            font-weight: 700;
        }

        .recon-table tr.section-gap td {
            padding-top: 14px;
            border-top: 1px dashed #d8c7bc;
        }

        .recon-table tr.total-row td {
            font-size: 15px;
            font-weight: 700;
            color: #452006;
            background: #faf3ee;
            padding: 12px 10px;
            border-bottom: none;
        }

        .diff-box {
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
            font-weight: 700;
            font-size: 14px;
        }

        .diff-match {
            background: #e7f6ed;
            color: #1f7443;
            border: 1px solid #b7e2c7;
        }

        .diff-over {
            background: #eaf3ff;
            color: #2157a8;
            border: 1px solid #bfd8ff;
        }

        .diff-short {
            background: #fdebec;
            color: #b82936;
            border: 1px solid #f4c2c7;
        }

        .diff-neutral {
            background: #f2ece7;
            color: #6b5345;
            border: 1px solid #ded2c9;
        }

        .notes-box {
            background: #faf9f8;
            border: 1px solid #ebe2dc;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 12.5px;
            color: #5c483d;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            min-width: 150px;
            padding: 12px 16px;
            border-radius: 9px;
            border: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-print {
            background: #76513b;
            color: #fff;
        }

        .btn-open {
            background: #452006;
            color: #fff;
        }

        .btn-logout {
            background: #fdebec;
            color: #b82936;
            border: 1px solid #f4c2c7;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .container {
                max-width: 100%;
            }

            .alert-success,
            .no-print {
                display: none !important;
            }

            .report-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        @media (max-width: 560px) {
            .meta-grid {
                grid-template-columns: 1fr;
            }

            .report-card {
                padding: 22px 18px;
            }
        }
    </style>
</head>
<body>

@php
    $diff = $shift->difference_amount !== null ? (float) $shift->difference_amount : null;
    $diffClass = $diff === null
        ? 'diff-neutral'
        : (abs($diff) < 0.01 ? 'diff-match' : ($diff > 0 ? 'diff-over' : 'diff-short'));
    $diffLabel = $diff === null
        ? 'Shift ditutup melalui logout'
        : (abs($diff) < 0.01
            ? 'Sesuai (Rp 0)'
            : ($diff > 0
                ? 'Lebih (+Rp ' . number_format($diff, 0, ',', '.') . ')'
                : 'Kurang (-Rp ' . number_format(abs($diff), 0, ',', '.') . ')'));
@endphp

<div class="container">
    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    <article class="report-card">
        <header class="report-header">
            <div class="brand">
                <img src="{{ asset('images/logo kedai karo.png') }}" alt="Logo KEDAI KARO">
                <div>
                    <h1>Laporan Closing Kasir</h1>
                    <p>KEDAI KARO • Ringkasan Penutupan Shift</p>
                </div>
            </div>
            <span class="shift-tag">Shift #{{ $shift->id }}</span>
        </header>

        <div class="meta-grid">
            <div class="meta-item">
                <span>Kasir</span>
                <strong>{{ $kasir?->name ?? 'Kasir' }}</strong>
            </div>
            <div class="meta-item">
                <span>Tanggal</span>
                <strong>{{ $shift->opened_at ? $shift->opened_at->locale('id')->translatedFormat('l, d F Y') : '-' }}</strong>
            </div>
            <div class="meta-item">
                <span>Waktu Buka Shift</span>
                <strong>{{ $shift->opened_at ? $shift->opened_at->format('d/m/Y H:i:s') . ' WIB' : '-' }}</strong>
            </div>
            <div class="meta-item">
                <span>Waktu Tutup Shift</span>
                <strong>{{ $shift->closed_at ? $shift->closed_at->format('d/m/Y H:i:s') . ' WIB' : '-' }}</strong>
            </div>
        </div>

        <table class="recon-table">
            <tbody>
                <tr>
                    <td>Saldo Awal Shift</td>
                    <td>Rp {{ number_format((float) $shift->opening_balance, 0, ',', '.') }}</td>
                </tr>
                <tr class="section-gap">
                    <td>Penjualan Tunai ({{ $summary['cash_transactions_count'] }} transaksi)</td>
                    <td>Rp {{ number_format($summary['cash_sales'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Penjualan QRIS</td>
                    <td>Rp {{ number_format($summary['qris_sales'], 0, ',', '.') }}</td>
                </tr>
                @if($summary['transfer_sales'] > 0)
                    <tr>
                        <td>Penjualan Transfer</td>
                        <td>Rp {{ number_format($summary['transfer_sales'], 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if($summary['other_non_cash_sales'] > 0)
                    <tr>
                        <td>Non-Tunai Lainnya</td>
                        <td>Rp {{ number_format($summary['other_non_cash_sales'], 0, ',', '.') }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Total Penjualan Shift ({{ $summary['total_transactions'] }} transaksi)</td>
                    <td>Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}</td>
                </tr>
                <tr class="section-gap total-row">
                    <td>Kas Seharusnya di Laci</td>
                    <td>Rp {{ number_format((float) ($shift->expected_closing_balance ?: $summary['expected_closing_balance']), 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row" style="background:#f3eae4;">
                    <td>Uang Fisik di Laci</td>
                    <td>
                        {{ $shift->actual_closing_balance !== null ? 'Rp ' . number_format((float) $shift->actual_closing_balance, 0, ',', '.') : '-' }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="diff-box {{ $diffClass }}">
            <span>Selisih Kas</span>
            <span>{{ $diffLabel }}</span>
        </div>

        @if($shift->note || $shift->closing_note)
            <div class="notes-box">
                @if($shift->note)
                    <div><strong>Catatan Buka Shift:</strong> {{ $shift->note }}</div>
                @endif
                @if($shift->closing_note)
                    <div><strong>Catatan Closing:</strong> {{ $shift->closing_note }}</div>
                @endif
            </div>
        @endif

        <div class="actions no-print">
            <button type="button" class="btn btn-print" onclick="window.print()">
                🖨️ Cetak Laporan Closing
            </button>

            <a href="{{ route('kasir.opening-balance.create') }}" class="btn btn-open">
                🔓 Buka Shift Baru
            </a>

            <form action="{{ route('kasir.logout') }}" method="POST" style="flex:1;min-width:150px;display:flex;">
                @csrf
                <button type="submit" class="btn btn-logout" style="width:100%;">
                    🚪 Logout
                </button>
            </form>
        </div>
    </article>
</div>

</body>
</html>
