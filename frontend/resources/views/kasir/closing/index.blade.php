<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Closing Kasir - KEDAI KARO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #988276;
            color: #42230f;
            min-height: 100vh;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 225px;
            background: #fff;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 150px;
            height: 150px;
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
            gap: 12px;
            width: 100%;
            padding: 13px 15px;
            border: none;
            background: transparent;
            border-radius: 7px;
            text-decoration: none;
            color: #42230f;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-align: left;
            transition: 0.2s;
        }

        .menu-item:hover {
            background: #fff0e9;
        }

        .menu-item.active {
            background: #fcebe5;
            color: #d73535;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .menu-divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 15px 0;
        }

        .logout {
            color: #e34b59;
        }

        .main-content {
            flex: 1;
            padding: 25px 22px;
            overflow-x: hidden;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            color: #fff;
            flex-wrap: wrap;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 13px;
            opacity: 0.92;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .profile {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            color: #42230f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .content-wrap {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 13px;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-card {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 112px;
        }

        .stat-label {
            font-size: 12px;
            color: #8c7b71;
            font-weight: 600;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #42230f;
            margin: 10px 0 8px;
            font-variant-numeric: tabular-nums;
        }

        .stat-sub {
            font-size: 11.5px;
            color: #76513b;
            font-weight: 600;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1fr 1.08fr;
            gap: 18px;
            align-items: start;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 22px 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .card h2 {
            font-size: 16px;
            color: #42230f;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0e8e2;
        }

        .summary-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            padding: 4px 0;
        }

        .summary-row span {
            color: #6f5b4f;
        }

        .summary-row strong {
            color: #42230f;
            font-variant-numeric: tabular-nums;
        }

        .summary-divider {
            border: none;
            border-top: 1px dashed #dfd2c8;
            margin: 6px 0;
        }

        .summary-highlight {
            background: #faf3ee;
            border: 1px solid #e7d8ce;
            border-radius: 8px;
            padding: 12px 14px;
            margin-top: 6px;
        }

        .summary-highlight strong {
            font-size: 16px;
            color: #452006;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #42230f;
            margin-bottom: 7px;
        }

        .nominal-wrap {
            display: flex;
            align-items: stretch;
            border: 2px solid #dfd2c9;
            border-radius: 10px;
            overflow: hidden;
            background: #faf9f8;
        }

        .nominal-wrap:focus-within {
            border-color: #452006;
            background: #fff;
        }

        .nominal-prefix {
            display: inline-flex;
            align-items: center;
            padding: 0 14px;
            background: #f1e8e2;
            color: #42230f;
            font-weight: 700;
            font-size: 16px;
            border-right: 1px solid #dfd2c9;
        }

        .nominal-input {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            padding: 13px 14px;
            font-size: 22px;
            font-weight: 700;
            color: #42230f;
            font-variant-numeric: tabular-nums;
            width: 100%;
        }

        .btn-match {
            margin-top: 8px;
            padding: 7px 12px;
            border: 1px solid #d9c9be;
            border-radius: 7px;
            background: #f8f2ee;
            color: #5b3a29;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-match:hover {
            background: #efe4dc;
        }

        .diff-banner {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
            border: 1px solid #e6d8cf;
            background: #f8f4f1;
            color: #6f5b4f;
        }

        .diff-banner.is-match {
            background: #e7f6ed;
            border-color: #b7e2c7;
            color: #1f7443;
        }

        .diff-banner.is-over {
            background: #eaf3ff;
            border-color: #bfd8ff;
            color: #2157a8;
        }

        .diff-banner.is-short {
            background: #fdebec;
            border-color: #f4c2c7;
            color: #b82936;
        }

        .note-input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dcd0c7;
            border-radius: 8px;
            font-size: 13px;
            color: #42230f;
            outline: none;
        }

        .note-input:focus {
            border-color: #452006;
        }

        .btn-close-submit {
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 9px;
            background: #452006;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-close-submit:hover {
            background: #612e0b;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            min-width: 680px;
        }

        th {
            background: #f6efe9;
            color: #42230f;
            padding: 11px 10px;
            text-align: left;
            font-weight: 700;
        }

        td {
            padding: 11px 10px;
            border-bottom: 1px solid #f0e8e2;
            color: #4a3123;
            font-variant-numeric: tabular-nums;
        }

        .badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-match {
            background: #e7f6ed;
            color: #1f7443;
        }

        .badge-over {
            background: #eaf3ff;
            color: #2157a8;
        }

        .badge-short {
            background: #fdebec;
            color: #b82936;
        }

        .badge-neutral {
            background: #efe7e1;
            color: #6b5345;
        }

        .btn-link {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 6px;
            background: #76513b;
            color: #fff;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-link:hover {
            background: #5b3d2b;
        }

        .empty {
            text-align: center;
            color: #8c7b71;
            padding: 22px 10px;
            font-size: 13px;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .two-col {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 12px;
            }

            .logo img {
                width: 90px;
                height: 90px;
            }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }

            .main-content {
                padding: 16px 12px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>
<body>

<div class="dashboard">
    @include('partials.kasir-sidebar', ['active' => 'closing'])

    <main class="main-content">
        @include('partials.panel-header', [
            'title' => 'Closing Kasir',
            'subtitle' => 'Rekap penjualan shift dan pencocokan uang fisik laci sebelum menutup kasir.',
            'role' => 'kasir',
            'userName' => $kasir?->name ?? null,
        ])

        <div class="content-wrap kk-page-surface">
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Saldo Awal Shift</div>
                    <div class="stat-value">Rp {{ number_format((float) $shift->opening_balance, 0, ',', '.') }}</div>
                    <div class="stat-sub">Dibuka {{ $shift->opened_at ? $shift->opened_at->format('H:i') . ' WIB' : '-' }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Penjualan Tunai Shift</div>
                    <div class="stat-value">Rp {{ number_format($summary['cash_sales'], 0, ',', '.') }}</div>
                    <div class="stat-sub">{{ $summary['cash_transactions_count'] }} transaksi tunai berhasil</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Penjualan Non-Tunai</div>
                    <div class="stat-value">Rp {{ number_format($summary['non_cash_sales'], 0, ',', '.') }}</div>
                    <div class="stat-sub">{{ $summary['non_cash_transactions_count'] }} transaksi (QRIS)</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Kas Seharusnya</div>
                    <div class="stat-value" style="color:#452006;">Rp {{ number_format($summary['expected_closing_balance'], 0, ',', '.') }}</div>
                    <div class="stat-sub">Saldo awal + penjualan tunai</div>
                </div>
            </div>

            <div class="two-col">
                <section class="card">
                    <h2>Rincian Shift Aktif</h2>
                    <div class="summary-list">
                        <div class="summary-row">
                            <span>Kasir Bertugas</span>
                            <strong>{{ $kasir?->name ?? 'Kasir' }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Tanggal Shift</span>
                            <strong>{{ $shift->opened_at ? $shift->opened_at->locale('id')->translatedFormat('l, d F Y') : '-' }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Waktu Buka Shift</span>
                            <strong>{{ $shift->opened_at ? $shift->opened_at->format('H:i:s') . ' WIB' : '-' }}</strong>
                        </div>
                        @if($shift->note)
                            <div class="summary-row">
                                <span>Catatan Buka Shift</span>
                                <strong>{{ $shift->note }}</strong>
                            </div>
                        @endif

                        <hr class="summary-divider">

                        <div class="summary-row">
                            <span>Total Transaksi Berhasil</span>
                            <strong>{{ $summary['total_transactions'] }} transaksi</strong>
                        </div>
                        <div class="summary-row">
                            <span>Penjualan Tunai</span>
                            <strong>Rp {{ number_format($summary['cash_sales'], 0, ',', '.') }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Penjualan QRIS</span>
                            <strong>Rp {{ number_format($summary['qris_sales'], 0, ',', '.') }}</strong>
                        </div>
                        @if($summary['transfer_sales'] > 0)
                            <div class="summary-row">
                                <span>Penjualan Transfer</span>
                                <strong>Rp {{ number_format($summary['transfer_sales'], 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        @if($summary['other_non_cash_sales'] > 0)
                            <div class="summary-row">
                                <span>Non-Tunai Lainnya</span>
                                <strong>Rp {{ number_format($summary['other_non_cash_sales'], 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        <div class="summary-row">
                            <span>Total Penjualan Shift</span>
                            <strong>Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}</strong>
                        </div>

                        <hr class="summary-divider">

                        <div class="summary-row">
                            <span>Saldo Awal</span>
                            <strong>Rp {{ number_format((float) $shift->opening_balance, 0, ',', '.') }}</strong>
                        </div>
                        <div class="summary-row summary-highlight">
                            <span>Ekspektasi Kas di Laci</span>
                            <strong>Rp {{ number_format($summary['expected_closing_balance'], 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <h2>Form Closing Kasir</h2>

                    <form
                        action="{{ route('kasir.closing.store') }}"
                        method="POST"
                        id="closingForm"
                        @if(($kasirSettings->confirm_before_closing ?? true))
                            data-confirm="Pastikan uang fisik di laci sudah dihitung dengan benar. Setelah ditutup, shift ini akan selesai dan Anda perlu membuka shift baru untuk transaksi berikutnya."
                            data-confirm-title="Tutup Kasir Sekarang?"
                            data-confirm-ok="Ya, Tutup Kasir"
                            data-confirm-variant="warning"
                        @endif
                    >
                        @csrf

                        <div class="form-group">
                            <label for="actualBalanceDisplay">Uang Fisik di Laci (Rp)</label>
                            <div class="nominal-wrap">
                                <span class="nominal-prefix">Rp</span>
                                <input
                                    type="text"
                                    id="actualBalanceDisplay"
                                    class="nominal-input"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="0"
                                    value="{{ old('actual_closing_balance') !== null && old('actual_closing_balance') !== '' ? number_format((float) old('actual_closing_balance'), 0, ',', '.') : '' }}"
                                    required
                                >
                                <input
                                    type="hidden"
                                    id="actualBalanceRaw"
                                    name="actual_closing_balance"
                                    value="{{ old('actual_closing_balance', '') }}"
                                >
                            </div>

                            <button type="button" class="btn-match" id="matchExpectedBtn">
                                ✓ Samakan dengan Kas Seharusnya (Rp {{ number_format($summary['expected_closing_balance'], 0, ',', '.') }})
                            </button>
                        </div>

                        <div class="diff-banner" id="diffBanner">
                            Status Selisih: Masukkan nominal uang fisik di laci untuk menghitung selisih.
                        </div>

                        <div class="form-group">
                            <label for="closingNote">Catatan Closing (Opsional)</label>
                            <input
                                type="text"
                                id="closingNote"
                                name="closing_note"
                                class="note-input"
                                maxlength="255"
                                value="{{ old('closing_note') }}"
                                placeholder="Contoh: Uang disetor ke owner, selisih kembalian, dll."
                            >
                        </div>

                        <button type="submit" class="btn-close-submit">
                            Tutup Kasir &amp; Simpan Closing
                        </button>
                    </form>
                </section>
            </div>

            <section class="card">
                <h2>Riwayat Closing Terakhir</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal / Waktu</th>
                                <th>Saldo Awal</th>
                                <th>Kas Seharusnya</th>
                                <th>Kas Fisik</th>
                                <th>Selisih</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentClosings as $item)
                                @php
                                    $diff = $item->difference_amount !== null ? (float) $item->difference_amount : null;
                                @endphp
                                <tr>
                                    <td>
                                        {{ $item->opened_at ? $item->opened_at->format('d/m/Y H:i') : '-' }}
                                        →
                                        {{ $item->closed_at ? $item->closed_at->format('H:i') . ' WIB' : '-' }}
                                    </td>
                                    <td>Rp {{ number_format((float) $item->opening_balance, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format((float) $item->expected_closing_balance, 0, ',', '.') }}</td>
                                    <td>
                                        {{ $item->actual_closing_balance !== null ? 'Rp ' . number_format((float) $item->actual_closing_balance, 0, ',', '.') : '-' }}
                                    </td>
                                    <td>
                                        @if($diff === null)
                                            <span class="badge badge-neutral">Ditutup via Logout</span>
                                        @elseif(abs($diff) < 0.01)
                                            <span class="badge badge-match">Sesuai (Rp 0)</span>
                                        @elseif($diff > 0)
                                            <span class="badge badge-over">Lebih +Rp {{ number_format($diff, 0, ',', '.') }}</span>
                                        @else
                                            <span class="badge badge-short">Kurang -Rp {{ number_format(abs($diff), 0, ',', '.') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('kasir.closing.summary', $item->id) }}" class="btn-link">Ringkasan</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">Belum ada riwayat closing kasir sebelumnya.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

@php
    $expectedClosingJs = (float) $summary['expected_closing_balance'];
@endphp

<script>
    (function () {
        const expected = @json($expectedClosingJs);
        const displayInput = document.getElementById('actualBalanceDisplay');
        const rawInput = document.getElementById('actualBalanceRaw');
        const diffBanner = document.getElementById('diffBanner');
        const matchBtn = document.getElementById('matchExpectedBtn');
        const form = document.getElementById('closingForm');

        function formatId(n) {
            return Math.round(n).toLocaleString('id-ID');
        }

        function updateDiffBanner(rawVal) {
            if (!diffBanner) return;

            diffBanner.classList.remove('is-match', 'is-over', 'is-short');

            if (rawVal === '') {
                diffBanner.textContent = 'Status Selisih: Masukkan nominal uang fisik di laci untuk menghitung selisih.';
                return;
            }

            const actual = Number(rawVal);
            const diff = Math.round(actual - expected);

            if (Math.abs(diff) === 0) {
                diffBanner.classList.add('is-match');
                diffBanner.textContent = 'Status Selisih: ✓ Sesuai (Rp 0)';
            } else if (diff > 0) {
                diffBanner.classList.add('is-over');
                diffBanner.textContent = 'Status Selisih: ▲ Lebih (+Rp ' + formatId(diff) + ')';
            } else {
                diffBanner.classList.add('is-short');
                diffBanner.textContent = 'Status Selisih: ▼ Kurang (-Rp ' + formatId(Math.abs(diff)) + ')';
            }
        }

        function applyDigits(digits) {
            const cleaned = String(digits || '').replace(/[^\d]/g, '');
            if (cleaned === '') {
                displayInput.value = '';
                rawInput.value = '';
                updateDiffBanner('');
                return;
            }

            const normalized = String(parseInt(cleaned, 10));
            displayInput.value = formatId(Number(normalized));
            rawInput.value = normalized;
            updateDiffBanner(normalized);
        }

        if (displayInput && rawInput) {
            displayInput.addEventListener('input', function () {
                applyDigits(displayInput.value);
            });

            if (matchBtn) {
                matchBtn.addEventListener('click', function () {
                    applyDigits(String(Math.round(expected)));
                    displayInput.focus();
                });
            }

            updateDiffBanner(rawInput.value);

            if (form) {
                form.addEventListener('submit', function () {
                    const digits = displayInput.value.replace(/[^\d]/g, '');
                    rawInput.value = digits === '' ? '' : String(parseInt(digits, 10));
                });
            }
        }
    })();
</script>

</body>
</html>
