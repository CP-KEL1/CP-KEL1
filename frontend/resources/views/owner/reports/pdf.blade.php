
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kedai Karo</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2, p {
            text-align: center;
        }

        h2 {
            margin-bottom: 5px;
        }

        .summary {
            width: 100%;
            margin: 25px 0;
            border-collapse: collapse;
        }

        .summary td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        table.sales {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table.sales th,
        table.sales td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table.sales th {
            background-color: #eee;
        }

        .total {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>LAPORAN PENJUALAN KEDAI KARO</h2>
    <p>Periode: {{ $startDate->format('d-m-Y') }}
        sampai {{ $endDate->format('d-m-Y') }}</p>

    <table class="summary">
        <tr>
            <td>Total Pendapatan</td>
            <td>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Transaksi</td>
            <td>{{ $totalTransactions }}</td>
        </tr>
        <tr>
            <td>Rata-rata Transaksi</td>
            <td>Rp {{ number_format($averageTransaction, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Menu Terlaris</td>
            <td>{{ $bestMenu->name ?? 'Belum ada penjualan' }}</td>
        </tr>
    </table>

    <h3>Rincian Pendapatan Harian</h3>

    <table class="sales">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($salesChart as $index => $sale)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sale['date'] }}</td>
                    <td>
                        Rp {{ number_format($sale['total'], 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
