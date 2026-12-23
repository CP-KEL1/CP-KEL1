<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Input Saldo Awal Kasir - KEDAI KARO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f7f6f4;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 18px;
        }

        .page-frame {
            width: 100%;
            max-width: 1120px;
            min-height: calc(100vh - 36px);
            background: #a18e87;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            padding: 24px;
            gap: 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: #ffffff;
            padding: 4px;
            object-fit: contain;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .brand-sub {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 2px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .live-clock {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .kasir-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 5px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.94);
            color: #42230f;
            font-size: 12px;
            font-weight: 700;
        }

        .kasir-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #452006;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-logout {
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(66, 35, 15, 0.72);
            color: #ffffff;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-logout:hover {
            background: #42230f;
        }

        .center-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 560px;
            background: #ffffff;
            border-radius: 14px;
            padding: 32px 30px;
            box-shadow: 0 12px 32px rgba(45, 22, 10, 0.18);
        }

        .step-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f5ece6;
            color: #76513b;
            border: 1px solid #e6d7cd;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.2px;
            margin-bottom: 14px;
        }

        .card h1 {
            color: #42230f;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .card .subtitle {
            color: #6f5b4f;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-bottom: 16px;
            line-height: 1.45;
        }

        .alert-info {
            background: #fff6e8;
            color: #8a560f;
            border: 1px solid #f0d7a8;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #42230f;
            margin-bottom: 8px;
        }

        .nominal-wrap {
            display: flex;
            align-items: stretch;
            border: 2px solid #dfd2c9;
            border-radius: 10px;
            overflow: hidden;
            background: #faf9f8;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .nominal-wrap:focus-within {
            border-color: #452006;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(69, 32, 6, 0.08);
        }

        .nominal-prefix {
            display: inline-flex;
            align-items: center;
            padding: 0 16px;
            background: #f1e8e2;
            color: #42230f;
            font-weight: 700;
            font-size: 18px;
            border-right: 1px solid #dfd2c9;
        }

        .nominal-input {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            padding: 15px 16px;
            font-size: 24px;
            font-weight: 700;
            color: #42230f;
            font-variant-numeric: tabular-nums;
            width: 100%;
        }

        .nominal-input::placeholder {
            color: #b7a79d;
            font-weight: 600;
        }

        .presets {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 10px;
        }

        .preset-btn {
            padding: 9px 10px;
            border: 1px solid #e2d5cc;
            border-radius: 8px;
            background: #faf6f3;
            color: #4a2b19;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .preset-btn:hover {
            background: #efe4dc;
            border-color: #c8b2a3;
        }

        .preset-btn.active {
            background: #452006;
            border-color: #452006;
            color: #ffffff;
        }

        .note-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dcd0c7;
            border-radius: 8px;
            font-size: 13px;
            color: #42230f;
            background: #ffffff;
            outline: none;
        }

        .note-input:focus {
            border-color: #452006;
        }

        .last-shift-info {
            font-size: 12px;
            color: #7c675b;
            background: #f9f5f2;
            border: 1px dashed #dfd0c6;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 18px;
        }

        .submit-btn {
            width: 100%;
            padding: 14px 18px;
            background: #452006;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.1s ease;
        }

        .submit-btn:hover {
            background: #5f2d0a;
        }

        .submit-btn:active {
            transform: translateY(1px);
        }

        @media (max-width: 600px) {
            .page-frame {
                padding: 16px;
            }

            .card {
                padding: 24px 18px;
            }

            .card h1 {
                font-size: 20px;
            }

            .nominal-input {
                font-size: 20px;
            }

            .presets {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <div class="page-frame">
        <header class="topbar">
            <div class="brand">
                <img src="{{ asset('images/logo kedai karo.png') }}" alt="Logo KEDAI KARO" class="brand-logo">
                <div>
                    <div class="brand-title">KEDAI KARO</div>
                    <div class="brand-sub">Portal Kasir • Pembukaan Shift</div>
                </div>
            </div>

            <div class="topbar-right">
                <div class="live-clock">
                    🕒 <span id="openingLiveClock">{{ now()->locale('id')->translatedFormat('l, d F Y • H:i:s') }} WIB</span>
                </div>

                <div class="kasir-chip">
                    <span class="kasir-avatar">{{ strtoupper(substr($kasir?->name ?? 'K', 0, 1)) }}</span>
                    <span>{{ $kasir?->name ?? 'Kasir' }}</span>
                </div>

                <form action="{{ route('kasir.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        <main class="center-wrap">
            <section class="card">
                <div class="step-pill">💰 Pembukaan Shift Kasir</div>
                <h1>Input Saldo Awal Kasir</h1>
                <p class="subtitle">
                    Masukkan nominal uang tunai (modal kas) yang tersedia di laci kasir saat ini sebelum masuk ke dashboard dan mulai melayani transaksi.
                </p>

                @if(session('info'))
                    <div class="alert alert-info">{{ session('info') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @if($lastShift)
                    <div class="last-shift-info">
                        Shift sebelumnya: <strong>Rp {{ number_format((float) $lastShift->opening_balance, 0, ',', '.') }}</strong>
                        ({{ $lastShift->opened_at ? $lastShift->opened_at->locale('id')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }})
                    </div>
                @endif

                <form action="{{ route('kasir.opening-balance.store') }}" method="POST" id="openingBalanceForm">
                    @csrf

                    <div class="form-group">
                        <label for="openingBalanceDisplay">Saldo Awal (Modal Laci Kasir)</label>

                        @php
                            $initialOpeningVal = old('opening_balance');
                            if ($initialOpeningVal === null || $initialOpeningVal === '') {
                                $initialOpeningVal = ($defaultOpeningBalance ?? 0) > 0 ? (int) $defaultOpeningBalance : '';
                            }
                        @endphp
                        <div class="nominal-wrap">
                            <span class="nominal-prefix">Rp</span>
                            <input
                                type="text"
                                id="openingBalanceDisplay"
                                class="nominal-input"
                                inputmode="numeric"
                                autocomplete="off"
                                placeholder="0"
                                value="{{ $initialOpeningVal !== '' ? number_format((float) $initialOpeningVal, 0, ',', '.') : '' }}"
                                required
                                autofocus
                            >
                            <input
                                type="hidden"
                                id="openingBalanceRaw"
                                name="opening_balance"
                                value="{{ $initialOpeningVal }}"
                            >
                        </div>

                        <div class="presets">
                            <button type="button" class="preset-btn" data-amount="0">Rp 0</button>
                            <button type="button" class="preset-btn" data-amount="100000">Rp 100.000</button>
                            <button type="button" class="preset-btn" data-amount="200000">Rp 200.000</button>
                            <button type="button" class="preset-btn" data-amount="300000">Rp 300.000</button>
                            <button type="button" class="preset-btn" data-amount="500000">Rp 500.000</button>
                            <button type="button" class="preset-btn" data-amount="1000000">Rp 1.000.000</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="shiftNote">Catatan Shift (Opsional)</label>
                        <input
                            type="text"
                            id="shiftNote"
                            name="note"
                            class="note-input"
                            maxlength="255"
                            value="{{ old('note') }}"
                            placeholder="Contoh: Shift pagi, pecahan uang kecil tersedia..."
                        >
                    </div>

                    <button type="submit" class="submit-btn">
                        Buka Kasir
                    </button>
                </form>
            </section>
        </main>
    </div>

    <script>
        (function () {
            const displayInput = document.getElementById('openingBalanceDisplay');
            const rawInput = document.getElementById('openingBalanceRaw');
            const presetBtns = document.querySelectorAll('.preset-btn');
            const form = document.getElementById('openingBalanceForm');

            function formatRupiahDigits(digits) {
                if (digits === '') return '';
                const num = parseInt(digits, 10);
                if (isNaN(num)) return '';
                return num.toLocaleString('id-ID');
            }

            function syncPresetHighlight(rawValue) {
                presetBtns.forEach(function (btn) {
                    const amount = btn.getAttribute('data-amount');
                    btn.classList.toggle('active', rawValue !== '' && String(Number(rawValue)) === amount);
                });
            }

            function applyDigits(digits) {
                const cleaned = String(digits || '').replace(/[^\d]/g, '');
                if (cleaned === '') {
                    displayInput.value = '';
                    rawInput.value = '';
                    syncPresetHighlight('');
                    return;
                }
                const normalized = String(parseInt(cleaned, 10));
                displayInput.value = formatRupiahDigits(normalized);
                rawInput.value = normalized;
                syncPresetHighlight(normalized);
            }

            if (displayInput && rawInput) {
                displayInput.addEventListener('input', function () {
                    applyDigits(displayInput.value);
                });

                presetBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        applyDigits(btn.getAttribute('data-amount'));
                        displayInput.focus();
                    });
                });

                syncPresetHighlight(rawInput.value);

                form.addEventListener('submit', function () {
                    const digits = displayInput.value.replace(/[^\d]/g, '');
                    rawInput.value = digits === '' ? '' : String(parseInt(digits, 10));
                });
            }

            // Jam real-time WIB/WITA/WIT
            const clockEl = document.getElementById('openingLiveClock');
            if (clockEl) {
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

                function pad2(n) {
                    return String(n).padStart(2, '0');
                }

                function updateClock() {
                    const now = new Date();
                    const offset = -now.getTimezoneOffset();
                    const tz = offset === 480 ? 'WITA' : (offset === 540 ? 'WIT' : 'WIB');
                    clockEl.textContent =
                        days[now.getDay()] + ', ' +
                        pad2(now.getDate()) + ' ' +
                        months[now.getMonth()] + ' ' +
                        now.getFullYear() + ' • ' +
                        pad2(now.getHours()) + ':' +
                        pad2(now.getMinutes()) + ':' +
                        pad2(now.getSeconds()) + ' ' + tz;
                }

                updateClock();
                setInterval(updateClock, 1000);
            }
        })();
    </script>

</body>
</html>
