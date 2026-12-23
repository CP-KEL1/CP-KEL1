<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Kasir - KEDAI KARO</title>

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

        .settings-card {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #e7f6ed;
            color: #1f7443;
            border: 1px solid #b7e2c7;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            border-bottom: 2px solid #f0e6e0;
            padding-bottom: 12px;
            margin-bottom: 22px;
        }

        .tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 8px;
            background: #f5eee9;
            color: #5b3a29;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: 0.15s ease;
        }

        .tab-btn:hover {
            background: #ecdfd6;
        }

        .tab-btn.active {
            background: #452006;
            color: #fff;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
            gap: 22px;
            align-items: start;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #42230f;
            margin-bottom: 5px;
        }

        .section-sub {
            font-size: 12.5px;
            color: #7b6659;
            margin-bottom: 18px;
            line-height: 1.45;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #42230f;
            margin-bottom: 6px;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d8c8bc;
            border-radius: 8px;
            font-size: 13px;
            color: #42230f;
            background: #fff;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #452006;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #8c7b71;
        }

        .toggle-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }

        .toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 14px;
            border: 1px solid #ece0d7;
            border-radius: 9px;
            background: #faf6f3;
        }

        .toggle-info strong {
            display: block;
            font-size: 13px;
            color: #42230f;
            margin-bottom: 2px;
        }

        .toggle-info span {
            font-size: 11.5px;
            color: #7c675b;
        }

        .switch {
            position: relative;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: #cfc2b9;
            border-radius: 999px;
            transition: 0.2s;
        }

        .slider::before {
            content: '';
            position: absolute;
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background: #fff;
            border-radius: 50%;
            transition: 0.2s;
        }

        .switch input:checked + .slider {
            background: #23834d;
        }

        .switch input:checked + .slider::before {
            transform: translateX(20px);
        }

        .btn-primary {
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            background: #452006;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #612e0b;
        }

        .btn-secondary {
            padding: 10px 15px;
            border: 1px solid #d4c3b8;
            border-radius: 8px;
            background: #f8f2ee;
            color: #4a2b19;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-secondary:hover {
            background: #efe3db;
        }

        .btn-bt {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            background: #2157a8;
            color: #fff;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-bt:hover {
            background: #1a4587;
        }

        /* PREVIEW STRUK */
        .preview-box {
            background: #f4eeea;
            border: 1px dashed #d6c5b9;
            border-radius: 10px;
            padding: 16px;
        }

        .preview-label {
            font-size: 11px;
            font-weight: 700;
            color: #76513b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 10px;
            text-align: center;
        }

        .thermal-paper {
            background: #fff;
            margin: 0 auto;
            padding: 16px 14px;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            font-family: 'Courier New', monospace;
            font-size: 11.5px;
            color: #222;
            max-width: 280px;
            transition: max-width 0.2s ease;
        }

        .thermal-paper.size-58mm {
            max-width: 215px;
            font-size: 10.5px;
        }

        .thermal-paper.size-A4 {
            max-width: 100%;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .tp-center {
            text-align: center;
        }

        .tp-logo {
            width: 38px;
            height: 38px;
            object-fit: contain;
            margin-bottom: 4px;
        }

        .tp-hr {
            border: none;
            border-top: 1px dashed #aaa;
            margin: 8px 0;
        }

        .tp-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin: 3px 0;
        }

        .bt-status-box {
            padding: 14px 16px;
            border-radius: 10px;
            background: #f4f8ff;
            border: 1px solid #c9ddf8;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .bt-status-box strong {
            display: block;
            font-size: 13px;
            color: #1c4485;
            margin-bottom: 3px;
        }

        .bt-status-box span {
            font-size: 12px;
            color: #4f6b96;
        }

        .bt-compat-note {
            padding: 11px 14px;
            border-radius: 8px;
            background: #fff8ea;
            border: 1px solid #f2dca8;
            color: #8a560f;
            font-size: 12px;
            line-height: 1.45;
            margin-bottom: 16px;
        }

        .action-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 12px;
        }

        @media (max-width: 980px) {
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

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>
<body>

<div class="dashboard">
    @include('partials.kasir-sidebar', ['active' => 'settings'])

    <main class="main-content">
        @include('partials.panel-header', [
            'title' => 'Pengaturan Kasir',
            'subtitle' => 'Atur struk pelanggan & dapur, printer Bluetooth, suara notifikasi, operasional shift, dan akun kasir.',
            'role' => 'kasir',
            'userName' => $kasir?->name ?? null,
        ])

        <section class="settings-card kk-page-surface">
            @if(session('success'))
                <div class="alert alert-success">✓ {{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <nav class="tabs" aria-label="Tab Pengaturan Kasir">
                <a href="{{ route('kasir.settings.index', ['tab' => 'struk']) }}" class="tab-btn {{ $activeTab === 'struk' ? 'active' : '' }}">🧾 Struk</a>
                <a href="{{ route('kasir.settings.index', ['tab' => 'bluetooth']) }}" class="tab-btn {{ $activeTab === 'bluetooth' ? 'active' : '' }}">📡 Printer &amp; Bluetooth</a>
                <a href="{{ route('kasir.settings.index', ['tab' => 'notifikasi']) }}" class="tab-btn {{ $activeTab === 'notifikasi' ? 'active' : '' }}">🔔 Notifikasi &amp; Suara</a>
                <a href="{{ route('kasir.settings.index', ['tab' => 'operasional']) }}" class="tab-btn {{ $activeTab === 'operasional' ? 'active' : '' }}">💼 Operasional Shift</a>
                <a href="{{ route('kasir.settings.index', ['tab' => 'akun']) }}" class="tab-btn {{ $activeTab === 'akun' ? 'active' : '' }}">👤 Akun Kasir</a>
            </nav>

            {{-- TAB 1: STRUK --}}
            <div class="tab-panel {{ $activeTab === 'struk' ? 'active' : '' }}">
                <div class="two-col">
                    <form action="{{ route('kasir.settings.receipt.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h2 class="section-title">Pengaturan Struk</h2>
                        <p class="section-sub">Sesuaikan ukuran kertas, header toko, footer, serta elemen yang tampil pada Struk Pelanggan dan Struk Dapur.</p>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="paperSize">Ukuran Kertas Struk</label>
                                <select id="paperSize" name="paper_size">
                                    <option value="58mm" {{ $settings->paper_size === '58mm' ? 'selected' : '' }}>Thermal 58mm (Kecil)</option>
                                    <option value="80mm" {{ $settings->paper_size === '80mm' ? 'selected' : '' }}>Thermal 80mm (Standar)</option>
                                    <option value="A4" {{ $settings->paper_size === 'A4' ? 'selected' : '' }}>Kertas A4 / Biasa</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="defaultReceiptType">Default Jenis Struk</label>
                                <select id="defaultReceiptType" name="default_receipt_type">
                                    <option value="pelanggan" {{ $settings->default_receipt_type === 'pelanggan' ? 'selected' : '' }}>Struk Pelanggan (Dengan Harga)</option>
                                    <option value="dapur" {{ $settings->default_receipt_type === 'dapur' ? 'selected' : '' }}>Struk Dapur (Tanpa Harga)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="receiptHeaderTitle">Judul Header Struk</label>
                                <input type="text" id="receiptHeaderTitle" name="receipt_header_title" maxlength="100" value="{{ old('receipt_header_title', $settings->receipt_header_title) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="receiptHeaderPhone">Nomor Telepon (Opsional)</label>
                                <input type="text" id="receiptHeaderPhone" name="receipt_header_phone" maxlength="30" value="{{ old('receipt_header_phone', $settings->receipt_header_phone) }}" placeholder="0812-xxxx-xxxx">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="receiptHeaderAddress">Alamat Toko di Struk</label>
                            <input type="text" id="receiptHeaderAddress" name="receipt_header_address" maxlength="255" value="{{ old('receipt_header_address', $settings->receipt_header_address) }}">
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="receiptFooterText">Pesan Footer Struk</label>
                                <input type="text" id="receiptFooterText" name="receipt_footer_text" maxlength="255" value="{{ old('receipt_footer_text', $settings->receipt_footer_text) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="printCopies">Jumlah Salinan Cetak</label>
                                <select id="printCopies" name="print_copies">
                                    <option value="1" {{ (int) $settings->print_copies === 1 ? 'selected' : '' }}>1 Salinan</option>
                                    <option value="2" {{ (int) $settings->print_copies === 2 ? 'selected' : '' }}>2 Salinan</option>
                                    <option value="3" {{ (int) $settings->print_copies === 3 ? 'selected' : '' }}>3 Salinan</option>
                                </select>
                            </div>
                        </div>

                        <div class="toggle-list">
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <strong>Tampilkan Logo Kedai Karo</strong>
                                    <span>Menampilkan logo pada bagian atas struk pelanggan &amp; dapur.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="toggleLogo" name="show_logo_on_receipt" value="1" {{ $settings->show_logo_on_receipt ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <strong>Tampilkan Nama Kasir</strong>
                                    <span>Menampilkan nama kasir yang melayani transaksi.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="toggleCashier" name="show_cashier_name" value="1" {{ $settings->show_cashier_name ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <strong>Tampilkan Nama Pelanggan</strong>
                                    <span>Menampilkan nama pelanggan yang diisi saat konfirmasi pesanan.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="toggleCustomer" name="show_customer_name" value="1" {{ $settings->show_customer_name ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <strong>Tampilkan Catatan &amp; Varian di Struk Dapur</strong>
                                    <span>Menampilkan varian, tambahan, dan catatan pelanggan pada tiket dapur.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="toggleKitchenNotes" name="show_kitchen_notes" value="1" {{ $settings->show_kitchen_notes ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <strong>Auto-Cetak Saat Halaman Struk Dibuka</strong>
                                    <span>Otomatis membuka dialog cetak browser saat struk dibuka (khusus mode Browser/USB).</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="auto_print_receipt" value="1" {{ $settings->auto_print_receipt ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">💾 Simpan Pengaturan Struk</button>
                    </form>

                    <aside class="preview-box">
                        <div class="preview-label">Pratinjau Struk (<span id="previewSizeLabel">{{ $settings->paper_size }}</span>)</div>
                        <div style="display:flex;gap:6px;margin-bottom:12px;">
                            <button type="button" id="btnPreviewPelanggan" style="flex:1;padding:7px 8px;border:none;border-radius:7px;font-size:11.5px;font-weight:700;cursor:pointer;background:#452006;color:#fff;">Struk Pelanggan</button>
                            <button type="button" id="btnPreviewDapur" style="flex:1;padding:7px 8px;border:1px solid #d4c3b8;border-radius:7px;font-size:11.5px;font-weight:700;cursor:pointer;background:#fff;color:#4a2b19;">Struk Dapur</button>
                        </div>
                        <div class="thermal-paper size-{{ $settings->paper_size }}" id="thermalPreview">
                            <div class="tp-center">
                                <img src="{{ asset('images/logo kedai karo.png') }}" alt="Logo" class="tp-logo" id="previewLogo" style="{{ $settings->show_logo_on_receipt ? '' : 'display:none;' }}">
                                <div style="font-weight:bold;font-size:13px;" id="previewTitle">{{ $settings->receipt_header_title }}</div>
                                <div id="previewCustomerMetaBlock">
                                    <div style="font-size:10px;color:#555;" id="previewAddress">{{ $settings->receipt_header_address }}</div>
                                    <div style="font-size:10px;color:#555;" id="previewPhone">{{ $settings->receipt_header_phone ? 'Telp: ' . $settings->receipt_header_phone : '' }}</div>
                                </div>
                            </div>
                            <hr class="tp-hr">
                            <div>No: KK-CONTOH-01</div>
                            <div>Meja: Meja 03</div>
                            <div id="previewCustomer" style="{{ $settings->show_customer_name ? '' : 'display:none;' }}">Nama: Budi Santoso</div>
                            <div id="previewCashier" style="{{ $settings->show_cashier_name ? '' : 'display:none;' }}">Kasir: {{ $kasir?->name ?? 'Kasir' }}</div>
                            <div id="previewKitchenStatus" style="display:none;">Status: Diproses</div>
                            <hr class="tp-hr">
                            <div id="previewCustomerItems">
                                <div class="tp-row"><span>1x Nasi Goreng</span><span>Rp 25.000</span></div>
                                <div class="tp-row"><span>1x Es Teh</span><span>Rp 8.000</span></div>
                                <hr class="tp-hr">
                                <div class="tp-row" style="font-weight:bold;"><span>TOTAL</span><span>Rp 36.300</span></div>
                                <hr class="tp-hr">
                                <div class="tp-center" id="previewFooter">{{ $settings->receipt_footer_text }}</div>
                            </div>
                            <div id="previewKitchenItems" style="display:none;">
                                <div style="font-weight:bold;">1x Nasi Goreng</div>
                                <div class="js-preview-kitchen-note" style="font-size:10px;color:#333;padding-left:12px;{{ $settings->show_kitchen_notes ? '' : 'display:none;' }}">-&gt; Varian: Pedas | Tanpa bawang</div>
                                <div style="font-weight:bold;margin-top:6px;">1x Es Teh</div>
                                <div class="js-preview-kitchen-note" style="font-size:10px;color:#333;padding-left:12px;{{ $settings->show_kitchen_notes ? '' : 'display:none;' }}">-&gt; Varian: Dingin (Es)</div>
                                <hr class="tp-hr">
                                <div class="tp-row" style="font-weight:bold;"><span>TOTAL PORSI</span><span>2 porsi</span></div>
                                <hr class="tp-hr">
                                <div class="tp-center">Mohon siapkan sesuai urutan pesanan.</div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>

            {{-- TAB 2: PRINTER & BLUETOOTH --}}
            <div class="tab-panel {{ $activeTab === 'bluetooth' ? 'active' : '' }}">
                <h2 class="section-title">Printer &amp; Bluetooth Thermal</h2>
                <p class="section-sub">Hubungkan printer thermal Bluetooth (ESC/POS) langsung dari browser Chrome/Edge atau gunakan pencetakan browser / USB.</p>

                <div class="bt-compat-note" id="btCompatNotice">
                    <strong>Info Kompatibilitas Web Bluetooth:</strong> Fitur koneksi langsung Bluetooth didukung pada <strong>Google Chrome / Microsoft Edge</strong> (desktop &amp; Android) melalui <code>https://</code> atau <code>localhost</code>. Jika browser tidak mendukung, tetap gunakan mode <strong>Browser Print</strong>.
                </div>

                <div class="bt-status-box">
                    <div>
                        <strong id="btStatusTitle">
                            {{ $settings->bluetooth_device_name ? 'Printer Tersimpan: ' . $settings->bluetooth_device_name : 'Belum Ada Printer Bluetooth Tersimpan' }}
                        </strong>
                        <span id="btStatusSub">
                            {{ $settings->bluetooth_device_id ? 'ID Perangkat: ' . $settings->bluetooth_device_id : 'Klik tombol "Cari & Hubungkan Printer Bluetooth" untuk memasangkan printer thermal Anda.' }}
                        </span>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <button type="button" class="btn-bt" id="btnPairBluetooth">📡 Cari &amp; Hubungkan Printer Bluetooth</button>
                        <button type="button" class="btn-secondary" id="btnTestPrint">🖨️ Tes Cetak</button>
                    </div>
                </div>

                <form action="{{ route('kasir.settings.bluetooth.update') }}" method="POST" id="bluetoothSettingsForm">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="printerConnection">Metode Koneksi Printer</label>
                            <select id="printerConnection" name="printer_connection">
                                <option value="browser" {{ $settings->printer_connection === 'browser' ? 'selected' : '' }}>Browser Print (Standar / PDF)</option>
                                <option value="bluetooth" {{ $settings->printer_connection === 'bluetooth' ? 'selected' : '' }}>Bluetooth Thermal (ESC/POS)</option>
                                <option value="usb" {{ $settings->printer_connection === 'usb' ? 'selected' : '' }}>USB / Kabel (Via Driver Sistem)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="escposWidth">Lebar Karakter ESC/POS</label>
                            <select id="escposWidth" name="escpos_char_width">
                                <option value="32" {{ (int) $settings->escpos_char_width === 32 ? 'selected' : '' }}>32 Karakter (Kertas 58mm)</option>
                                <option value="48" {{ (int) $settings->escpos_char_width === 48 ? 'selected' : '' }}>48 Karakter (Kertas 80mm)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="btDeviceName">Nama Printer Bluetooth</label>
                            <input type="text" id="btDeviceName" name="bluetooth_device_name" maxlength="120" value="{{ old('bluetooth_device_name', $settings->bluetooth_device_name) }}" placeholder="Contoh: RPP02N / EPPOS-58mm">
                        </div>

                        <div class="form-group">
                            <label for="btDeviceId">ID Perangkat Bluetooth</label>
                            <input type="text" id="btDeviceId" name="bluetooth_device_id" maxlength="120" value="{{ old('bluetooth_device_id', $settings->bluetooth_device_id) }}" placeholder="Terisi otomatis saat pairing">
                        </div>
                    </div>

                    <div class="toggle-list">
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <strong>Auto-Cut Kertas (ESC/POS)</strong>
                                <span>Kirim perintah potong kertas otomatis setelah struk selesai dicetak (jika printer mendukung).</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="auto_cut_paper" value="1" {{ $settings->auto_cut_paper ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="toggle-row">
                            <div class="toggle-info">
                                <strong>Buka Laci Kasir Otomatis (Cash Drawer)</strong>
                                <span>Kirim sinyal RJ11 untuk membuka laci kasir otomatis saat mencetak struk.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="open_cash_drawer" value="1" {{ $settings->open_cash_drawer ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="action-row">
                        <button type="submit" class="btn-primary">💾 Simpan Pengaturan Printer</button>
                        <button type="button" class="btn-secondary" id="btnClearBluetooth">Hapus Printer Tersimpan</button>
                    </div>
                </form>
            </div>

            {{-- TAB 3: NOTIFIKASI & SUARA --}}
            <div class="tab-panel {{ $activeTab === 'notifikasi' ? 'active' : '' }}">
                <h2 class="section-title">Notifikasi &amp; Suara Kasir</h2>
                <p class="section-sub">Atur suara peringatan pesanan baru, pop-up toast, dan seberapa sering sistem menyinkronkan notifikasi.</p>

                <form action="{{ route('kasir.settings.notifications.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="toggle-list">
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <strong>Suara Notifikasi (Chime)</strong>
                                <span>Bunyikan nada singkat otomatis ketika ada pesanan baru atau pembayaran berhasil.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="sound_enabled" value="1" {{ $settings->sound_enabled ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="toggle-row">
                            <div class="toggle-info">
                                <strong>Pop-up Toast di Pojok Layar</strong>
                                <span>Tampilkan notifikasi pop-up singkat secara real-time saat ada pesanan/pembayaran baru.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="toast_enabled" value="1" {{ $settings->toast_enabled ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group" style="max-width:340px;">
                        <label for="pollIntervalSeconds">Interval Sinkronisasi Real-Time</label>
                        <select id="pollIntervalSeconds" name="poll_interval_seconds">
                            <option value="3" {{ (int) $settings->poll_interval_seconds === 3 ? 'selected' : '' }}>Setiap 3 detik (Paling Cepat)</option>
                            <option value="4" {{ (int) $settings->poll_interval_seconds === 4 ? 'selected' : '' }}>Setiap 4 detik (Disarankan)</option>
                            <option value="6" {{ (int) $settings->poll_interval_seconds === 6 ? 'selected' : '' }}>Setiap 6 detik (Normal)</option>
                            <option value="10" {{ (int) $settings->poll_interval_seconds === 10 ? 'selected' : '' }}>Setiap 10 detik (Hemat Daya)</option>
                        </select>
                    </div>

                    <div class="action-row">
                        <button type="submit" class="btn-primary">💾 Simpan Pengaturan Notifikasi</button>
                        <button type="button" class="btn-secondary" id="btnTestSound">🔊 Tes Suara</button>
                    </div>
                </form>
            </div>

            {{-- TAB 4: OPERASIONAL SHIFT --}}
            <div class="tab-panel {{ $activeTab === 'operasional' ? 'active' : '' }}">
                <h2 class="section-title">Operasional Shift (Buka &amp; Closing Kasir)</h2>
                <p class="section-sub">Tentukan modal awal default yang otomatis terisi saat membuka kasir serta aturan validasi ketika closing shift.</p>

                <form action="{{ route('kasir.settings.operational.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group" style="max-width:360px;">
                        <label for="defaultOpeningBalance">Saldo Awal Default (Rp)</label>
                        <input
                            type="text"
                            id="defaultOpeningBalance"
                            name="default_opening_balance"
                            inputmode="numeric"
                            value="{{ old('default_opening_balance', (float) $settings->default_opening_balance > 0 ? number_format((float) $settings->default_opening_balance, 0, ',', '.') : '0') }}"
                            placeholder="0"
                        >
                        <small>Nominal ini otomatis terisi pada halaman Buka Kasir setelah login.</small>
                    </div>

                    <div class="toggle-list">
                        <div class="toggle-row">
                            <div class="toggle-info">
                                <strong>Wajib Isi Catatan Jika Ada Selisih Closing</strong>
                                <span>Mewajibkan kasir mengisi alasan saat uang fisik laci berbeda dengan kas seharusnya.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="require_closing_note_on_diff" value="1" {{ $settings->require_closing_note_on_diff ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="toggle-row">
                            <div class="toggle-info">
                                <strong>Tampilkan Dialog Konfirmasi Sebelum Closing</strong>
                                <span>Menampilkan konfirmasi ulang saat kasir menekan tombol Tutup Kasir &amp; Simpan Closing.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="confirm_before_closing" value="1" {{ $settings->confirm_before_closing ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">💾 Simpan Pengaturan Operasional</button>
                </form>
            </div>

            {{-- TAB 5: AKUN KASIR --}}
            <div class="tab-panel {{ $activeTab === 'akun' ? 'active' : '' }}">
                <h2 class="section-title">Akun Kasir</h2>
                <p class="section-sub">Perbarui nama, email login, atau kata sandi akun kasir Anda.</p>

                <form action="{{ route('kasir.settings.account.update') }}" method="POST" style="max-width:560px;">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="kasirName">Nama Lengkap Kasir</label>
                        <input type="text" id="kasirName" name="name" value="{{ old('name', $kasir?->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="kasirEmail">Email Login</label>
                        <input type="email" id="kasirEmail" name="email" value="{{ old('email', $kasir?->email) }}" required>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kasirPassword">Password Baru (Opsional)</label>
                            <input type="password" id="kasirPassword" name="password" placeholder="Minimal 6 karakter">
                        </div>

                        <div class="form-group">
                            <label for="kasirPasswordConfirm">Konfirmasi Password Baru</label>
                            <input type="password" id="kasirPasswordConfirm" name="password_confirmation" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">💾 Simpan Akun Kasir</button>
                </form>
            </div>
        </section>
    </main>
</div>

@php
    $btSaveUrl = route('kasir.settings.bluetooth.update');
    $btCsrf = csrf_token();
@endphp

<script>
    (function () {
        // Live Receipt Preview
        const paperSelect = document.getElementById('paperSize');
        const previewEl = document.getElementById('thermalPreview');
        const previewSizeLabel = document.getElementById('previewSizeLabel');
        const titleInput = document.getElementById('receiptHeaderTitle');
        const addressInput = document.getElementById('receiptHeaderAddress');
        const phoneInput = document.getElementById('receiptHeaderPhone');
        const footerInput = document.getElementById('receiptFooterText');
        const toggleLogo = document.getElementById('toggleLogo');
        const toggleCashier = document.getElementById('toggleCashier');
        const toggleCustomer = document.getElementById('toggleCustomer');
        const toggleKitchenNotes = document.getElementById('toggleKitchenNotes');
        const defaultReceiptType = document.getElementById('defaultReceiptType');
        const btnPreviewPelanggan = document.getElementById('btnPreviewPelanggan');
        const btnPreviewDapur = document.getElementById('btnPreviewDapur');
        let previewMode = defaultReceiptType ? defaultReceiptType.value : 'pelanggan';

        function syncPreview() {
            if (!previewEl) return;
            const size = paperSelect ? paperSelect.value : '80mm';
            const isKitchenMode = previewMode === 'dapur';
            previewEl.classList.remove('size-58mm', 'size-80mm', 'size-A4');
            previewEl.classList.add('size-' + size);
            if (previewSizeLabel) previewSizeLabel.textContent = size;
            if (titleInput) document.getElementById('previewTitle').textContent = titleInput.value || 'Kedai Karo New';
            if (addressInput) document.getElementById('previewAddress').textContent = addressInput.value || '';
            if (phoneInput) document.getElementById('previewPhone').textContent = phoneInput.value ? 'Telp: ' + phoneInput.value : '';
            if (footerInput) document.getElementById('previewFooter').textContent = footerInput.value || '';
            if (toggleLogo) document.getElementById('previewLogo').style.display = toggleLogo.checked ? '' : 'none';
            if (toggleCashier) document.getElementById('previewCashier').style.display = toggleCashier.checked ? '' : 'none';
            if (toggleCustomer) document.getElementById('previewCustomer').style.display = toggleCustomer.checked ? '' : 'none';

            const custMeta = document.getElementById('previewCustomerMetaBlock');
            const kitchenStatus = document.getElementById('previewKitchenStatus');
            const custItems = document.getElementById('previewCustomerItems');
            const kitchenItems = document.getElementById('previewKitchenItems');
            if (custMeta) custMeta.style.display = isKitchenMode ? 'none' : '';
            if (kitchenStatus) kitchenStatus.style.display = isKitchenMode ? '' : 'none';
            if (custItems) custItems.style.display = isKitchenMode ? 'none' : '';
            if (kitchenItems) kitchenItems.style.display = isKitchenMode ? '' : 'none';

            document.querySelectorAll('.js-preview-kitchen-note').forEach(function (el) {
                el.style.display = (!toggleKitchenNotes || toggleKitchenNotes.checked) ? '' : 'none';
            });

            if (btnPreviewPelanggan && btnPreviewDapur) {
                btnPreviewPelanggan.style.background = isKitchenMode ? '#fff' : '#452006';
                btnPreviewPelanggan.style.color = isKitchenMode ? '#4a2b19' : '#fff';
                btnPreviewPelanggan.style.border = isKitchenMode ? '1px solid #d4c3b8' : 'none';
                btnPreviewDapur.style.background = isKitchenMode ? '#452006' : '#fff';
                btnPreviewDapur.style.color = isKitchenMode ? '#fff' : '#4a2b19';
                btnPreviewDapur.style.border = isKitchenMode ? 'none' : '1px solid #d4c3b8';
            }
        }

        if (btnPreviewPelanggan) {
            btnPreviewPelanggan.addEventListener('click', function () {
                previewMode = 'pelanggan';
                syncPreview();
            });
        }
        if (btnPreviewDapur) {
            btnPreviewDapur.addEventListener('click', function () {
                previewMode = 'dapur';
                syncPreview();
            });
        }
        if (defaultReceiptType) {
            defaultReceiptType.addEventListener('change', function () {
                previewMode = defaultReceiptType.value;
                syncPreview();
            });
        }

        [paperSelect, titleInput, addressInput, phoneInput, footerInput, toggleLogo, toggleCashier, toggleCustomer, toggleKitchenNotes].forEach(function (el) {
            if (!el) return;
            el.addEventListener('input', syncPreview);
            el.addEventListener('change', syncPreview);
        });
        syncPreview();

        // Format default opening balance
        const defaultBal = document.getElementById('defaultOpeningBalance');
        if (defaultBal) {
            defaultBal.addEventListener('input', function () {
                const digits = defaultBal.value.replace(/[^\d]/g, '');
                defaultBal.value = digits === '' ? '' : parseInt(digits, 10).toLocaleString('id-ID');
            });
        }

        // Test notification sound
        const testSoundBtn = document.getElementById('btnTestSound');
        if (testSoundBtn) {
            testSoundBtn.addEventListener('click', function () {
                if (typeof window.kkPlayNotifChime === 'function') {
                    window.kkPlayNotifChime();
                }
                if (window.kkToast) {
                    window.kkToast('🔊', 'Tes Suara Berhasil', 'Nada notifikasi pesanan baru telah diputar.', 'success');
                }
            });
        }

        // Web Bluetooth Printer Pairing & Test Print
        const btSaveUrl = @json($btSaveUrl);
        const btCsrf = @json($btCsrf);
        const pairBtn = document.getElementById('btnPairBluetooth');
        const clearBtn = document.getElementById('btnClearBluetooth');
        const testPrintBtn = document.getElementById('btnTestPrint');
        const btDeviceName = document.getElementById('btDeviceName');
        const btDeviceId = document.getElementById('btDeviceId');
        const printerConn = document.getElementById('printerConnection');
        const escposWidth = document.getElementById('escposWidth');
        const btStatusTitle = document.getElementById('btStatusTitle');
        const btStatusSub = document.getElementById('btStatusSub');
        let activeBtWritable = null;

        if (pairBtn) {
            pairBtn.addEventListener('click', async function () {
                if (!navigator.bluetooth) {
                    if (window.kkToast) {
                        window.kkToast('⚠️', 'Bluetooth Tidak Didukung', 'Browser ini belum mendukung Web Bluetooth. Gunakan Google Chrome / Microsoft Edge melalui https:// atau localhost.', 'error');
                    }
                    return;
                }

                try {
                    const device = await navigator.bluetooth.requestDevice({
                        acceptAllDevices: true,
                        optionalServices: ['000018f0-0000-1000-8000-00805f9b34fb']
                    });

                    const devName = device.name || 'Printer Thermal BT';
                    const devId = device.id || '';

                    try {
                        const server = await device.gatt.connect();
                        const service = await server.getPrimaryService('000018f0-0000-1000-8000-00805f9b34fb');
                        const chars = await service.getCharacteristics();
                        activeBtWritable = chars.find(c => c.properties.write || c.properties.writeWithoutResponse) || null;
                    } catch (gattErr) {}

                    if (btDeviceName) btDeviceName.value = devName;
                    if (btDeviceId) btDeviceId.value = devId;
                    if (printerConn) printerConn.value = 'bluetooth';
                    if (btStatusTitle) btStatusTitle.textContent = 'Printer Tersimpan: ' + devName;
                    if (btStatusSub) btStatusSub.textContent = devId ? 'ID Perangkat: ' + devId : 'Terhubung via Web Bluetooth';

                    fetch(btSaveUrl, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': btCsrf,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            printer_connection: 'bluetooth',
                            bluetooth_device_name: devName,
                            bluetooth_device_id: devId,
                            escpos_char_width: escposWidth ? escposWidth.value : '32',
                            auto_cut_paper: 1,
                            open_cash_drawer: 0
                        })
                    }).catch(function () {});

                    if (window.kkToast) {
                        window.kkToast('📡', 'Printer Terhubung', devName + ' berhasil dipasangkan dan disimpan.', 'success');
                    }
                } catch (err) {
                    if (err && err.name === 'NotFoundError') return;
                    if (window.kkToast) {
                        window.kkToast('⚠️', 'Gagal Menghubungkan', (err && err.message) ? err.message : 'Pastikan Bluetooth aktif dan printer menyala.', 'error');
                    }
                }
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                activeBtWritable = null;
                if (btDeviceName) btDeviceName.value = '';
                if (btDeviceId) btDeviceId.value = '';
                if (printerConn) printerConn.value = 'browser';
                if (btStatusTitle) btStatusTitle.textContent = 'Belum Ada Printer Bluetooth Tersimpan';
                if (btStatusSub) btStatusSub.textContent = 'Klik tombol "Cari & Hubungkan Printer Bluetooth" untuk memasangkan printer thermal Anda.';
            });
        }

        if (testPrintBtn) {
            testPrintBtn.addEventListener('click', async function () {
                if (activeBtWritable) {
                    try {
                        const enc = new TextEncoder();
                        const text = '=== TES CETAK ===\nKEDAI KARO KASIR\nPrinter Bluetooth OK!\n\n\n';
                        const bytes = new Uint8Array([0x1B, 0x40, ...enc.encode(text)]);
                        await activeBtWritable.writeValue(bytes);
                        if (window.kkToast) {
                            window.kkToast('✅', 'Tes Cetak Dikirim', 'Struk tes dikirim ke printer Bluetooth.', 'success');
                        }
                        return;
                    } catch (e) {}
                }

                window.print();
            });
        }
    })();
</script>

</body>
</html>
