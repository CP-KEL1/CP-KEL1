
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stok - KEDAI KARO</title>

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

        .error {
            background: #f8dddd;
            color: #a12d2d;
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
            min-height: 115px;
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
            line-height: 1.4;
        }

        .stat-value {
            font-size: 23px;
            font-weight: bold;
        }

        .stat-description {
            font-size: 10px;
            text-align: center;
            margin-top: 12px;
            color: #806c5d;
        }

        .safe {
            color: #23834d;
        }

        .low {
            color: #c58a27;
        }

        .empty-stock {
            color: #e04444;
        }

        /* JUDUL DAFTAR STOK */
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

        /* FILTER */
        .filter-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 17px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group {
            min-width: 0;
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            outline: none;
            background: white;
            color: #42230f;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #8b6045;
        }

        button {
            cursor: pointer;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            font-size: 13px;
        }

        .brown-button {
            background: #76513b;
            color: white;
        }

        .brown-button:hover {
            background: #5d3d2c;
        }

        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e8ded8;
            color: #42230f;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-size: 12px;
            white-space: nowrap;
        }

        /* TABEL STOK */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            font-size: 13px;
        }

        th {
            background: #f0ecea;
            padding: 14px 10px;
            text-align: left;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #e9e5e2;
            vertical-align: middle;
        }

        .stock-number {
            font-weight: bold;
            font-size: 14px;
        }

        .stock-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-safe {
            background: #d9f2e4;
            color: #23834d;
        }

        .badge-low {
            background: #fff0cc;
            color: #a87516;
        }

        .badge-empty {
            background: #f8dddd;
            color: #c03939;
        }

        .edit-button {
            background: #b8aaa5;
            color: white;
            padding: 9px 15px;
        }

        .edit-button:hover {
            background: #998780;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .info {
            color: #806c5d;
            font-size: 11px;
            margin-top: 13px;
        }

        /* POP-UP EDIT STOK */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            animation: modalShow 0.2s ease;
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .modal-header h3 {
            font-size: 18px;
        }

        .close-button {
            background: none;
            color: #777;
            font-size: 25px;
            padding: 0 5px;
        }

        .modal-menu-name {
            background: #f8f4f1;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 20px;
        }

        .cancel-button {
            background: #e8ded8;
            color: #42230f;
        }

        .cancel-button:hover {
            background: #d9ccc4;
        }

        .stock-hint {
            color: #806c5d;
            font-size: 11px;
            margin-top: 7px;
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

            .filter-form {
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

            .stat-card {
                padding: 14px 10px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-form button,
            .filter-form a {
                width: 100%;
            }
        }

        @media(max-width: 400px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .modal-content {
                padding: 18px;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.owner-sidebar', ['active' => 'stock'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        @include('partials.panel-header', [
            'title' => 'Kelola Stok',
            'subtitle' => 'Pantau dan perbarui ketersediaan stok menu KEDAI KARO.',
            'role' => 'owner',
        ])

        <!-- ISI HALAMAN -->
        <section class="content kk-page-surface">

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- RINGKASAN STOK -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">🍽️</div>
                        <div>
                            <div class="stat-label">Total Menu</div>
                            <div class="stat-value">
                                {{ number_format($totalMenus, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="stat-description">
                        Seluruh menu terdaftar
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">✅</div>
                        <div>
                            <div class="stat-label">Stok Aman</div>
                            <div class="stat-value safe">
                                {{ number_format($safeStock, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="stat-description">
                        Stok lebih dari 100
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">⚠️</div>
                        <div>
                            <div class="stat-label">Stok Menipis</div>
                            <div class="stat-value low">
                                {{ number_format($lowStock, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="stat-description">
                        Stok antara 1 sampai 100
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">❌</div>
                        <div>
                            <div class="stat-label">Stok Habis</div>
                            <div class="stat-value empty-stock">
                                {{ number_format($outOfStock, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="stat-description">
                        Stok berjumlah 0
                    </div>
                </div>

            </div>

            <!-- DAFTAR STOK -->
            <div class="section-header">
                <h3>Daftar Stok Menu</h3>

                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    <button
                        type="button"
                        class="brown-button"
                        onclick="openAddStockModal()">
                        + Tambah Stok
                    </button>

                    <a href="{{ route('categories.index') }}" class="reset-button">
                        📂 Kelola Kategori
                    </a>
                </div>
            </div>

            <!-- FILTER PENCARIAN -->
            <div class="filter-panel">

                <form action="{{ route('stock.index') }}"
                      method="GET"
                      class="filter-form">

                    <div class="form-group">
                        <label for="search">Cari Nama Menu</label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            placeholder="Masukkan nama menu..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <select name="category" id="category">
                            <option value="">Semua Kategori</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status Stok</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="Aman"
                                {{ request('status') == 'Aman' ? 'selected' : '' }}>
                                Aman
                            </option>
                            <option value="Menipis"
                                {{ request('status') == 'Menipis' ? 'selected' : '' }}>
                                Menipis
                            </option>
                            <option value="Habis"
                                {{ request('status') == 'Habis' ? 'selected' : '' }}>
                                Habis
                            </option>
                        </select>
                    </div>

                    <div style="display:flex; gap:7px;">
                        <button type="submit" class="brown-button">
                            Cari
                        </button>

                        <a href="{{ route('stock.index') }}" class="reset-button">
                            Reset
                        </a>
                    </div>

                </form>

            </div>

            <!-- TABEL STOK -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Jumlah Stok</th>
                            <th>Status Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($menus as $menu)

                            @php
                                if ($menu->stock > 100) {
                                    $stockStatus = 'Aman';
                                    $badgeClass = 'badge-safe';
                                } elseif ($menu->stock > 0) {
                                    $stockStatus = 'Menipis';
                                    $badgeClass = 'badge-low';
                                } else {
                                    $stockStatus = 'Habis';
                                    $badgeClass = 'badge-empty';
                                }
                            @endphp

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $menu->name }}</strong>
                                </td>

                                <td>{{ $menu->category_name }}</td>

                                <td>
                                    <span class="stock-number">
                                        {{ number_format($menu->stock, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="stock-badge {{ $badgeClass }}">
                                        {{ $stockStatus }}
                                    </span>
                                </td>

                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                        <button
                                            type="button"
                                            class="brown-button"
                                            style="padding:8px 11px;font-size:12px;"
                                            onclick="openAddStockModal({{ $menu->id }})">
                                            + Stok
                                        </button>

                                        <button
                                            type="button"
                                            class="edit-button"
                                            style="padding:8px 12px;font-size:12px;"
                                            onclick="openStockModal({{ $menu->id }})">
                                            Edit
                                        </button>

                                        @if($menu->stock > 0)
                                            <form action="{{ route('stock.destroy', $menu->id) }}"
                                                  method="POST"
                                                  style="display:inline;"
                                                  data-confirm="Stok menu &quot;{{ $menu->name }}&quot; akan diubah menjadi 0 dan statusnya menjadi Habis."
                                                  data-confirm-title="Kosongkan Stok?"
                                                  data-confirm-ok="Ya, Kosongkan"
                                                  data-confirm-variant="warning">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        style="background:#ed424d;color:white;padding:8px 11px;font-size:12px;">
                                                    Kosongkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Tidak ada data menu yang ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <p class="info">
                Keterangan: Stok Aman lebih dari 100, Stok Menipis 1–100,
                dan Stok Habis berjumlah 0.
            </p>

        </section>

    </main>

</div>

<!-- POP-UP TAMBAH STOK -->
<div class="modal" id="addStockModal" onclick="closeAddStockModalOutside(event)">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Stok Menu</h3>

            <button type="button" class="close-button" onclick="closeAddStockModal()">
                &times;
            </button>
        </div>

        <form action="{{ route('stock.add') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="addStockMenuId">Pilih Menu</label>
                <select id="addStockMenuId" name="menu_id" required onchange="updateAddStockPreview()">
                    <option value="">-- Pilih Menu --</option>
                    @foreach($allMenus as $itemMenu)
                        <option
                            value="{{ $itemMenu->id }}"
                            data-current-stock="{{ $itemMenu->stock }}"
                            {{ old('menu_id') == $itemMenu->id ? 'selected' : '' }}
                        >
                            {{ $itemMenu->name }} ({{ $itemMenu->category_name }}) — Stok saat ini: {{ $itemMenu->stock }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="modal-menu-name" id="addStockPreviewBox">
                <strong>Stok Saat Ini:</strong> <span id="previewCurrentStock">-</span>
                &nbsp;|&nbsp;
                <strong>Estimasi Stok Akhir:</strong> <span id="previewTotalStock" style="color:#23834d;font-weight:bold;">-</span>
            </div>

            <div class="form-group">
                <label for="addStockAmount">Jumlah Penambahan Stok</label>
                <input
                    type="number"
                    id="addStockAmount"
                    name="add_stock"
                    min="1"
                    value="{{ old('add_stock', 10) }}"
                    placeholder="Contoh: 20"
                    required
                    oninput="updateAddStockPreview()"
                >
                <p class="stock-hint">
                    Jumlah yang dimasukkan akan ditambahkan ke stok menu yang ada saat ini.
                </p>
            </div>

            <div class="form-group">
                <label for="addStockNote">Catatan (Opsional)</label>
                <input
                    type="text"
                    id="addStockNote"
                    name="note"
                    value="{{ old('note') }}"
                    placeholder="Contoh: Restok bahan pagi"
                    maxlength="255"
                >
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" onclick="closeAddStockModal()">
                    Batal
                </button>
                <button type="submit" class="brown-button">
                    + Tambahkan Stok
                </button>
            </div>
        </form>
    </div>
</div>

<!-- POP-UP EDIT STOK -->
@foreach($menus as $menu)
<div
    class="modal"
    id="stockModal-{{ $menu->id }}"
    onclick="closeStockModalOutside(event, {{ $menu->id }})">

    <div class="modal-content">

        <div class="modal-header">
            <h3>Edit Stok Menu</h3>

            <button
                type="button"
                class="close-button"
                onclick="closeStockModal({{ $menu->id }})">
                &times;
            </button>
        </div>

        <div class="modal-menu-name">
            <strong>Nama Menu:</strong>
            {{ $menu->name }}
        </div>

        <form
            action="{{ route('stock.update', $menu->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="category-{{ $menu->id }}">
                    Kategori Menu
                </label>

                <select id="category-{{ $menu->id }}" name="category_id" required>
                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ (int) $menu->category_id === (int) $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }} ({{ $category->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="stock-{{ $menu->id }}">
                    Jumlah Stok
                </label>

                <input
                    type="number"
                    id="stock-{{ $menu->id }}"
                    name="stock"
                    min="0"
                    value="{{ $menu->stock }}"
                    required
                >

                <p class="stock-hint">
                    Masukkan jumlah stok terbaru untuk menu ini.
                </p>
            </div>

            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-button"
                    onclick="closeStockModal({{ $menu->id }})">
                    Batal
                </button>

                <button
                    type="submit"
                    class="brown-button">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>
@endforeach


<!-- JAVASCRIPT POP-UP -->
<script>

    function openAddStockModal(menuId) {
        const modal = document.getElementById('addStockModal');
        const select = document.getElementById('addStockMenuId');
        const amountInput = document.getElementById('addStockAmount');

        if (menuId && select) {
            select.value = String(menuId);
        }
        updateAddStockPreview();

        if (modal) {
            modal.classList.add('show');
            if (amountInput) amountInput.focus();
        }
    }

    function closeAddStockModal() {
        const modal = document.getElementById('addStockModal');
        if (modal) {
            modal.classList.remove('show');
        }
    }

    function closeAddStockModalOutside(event) {
        if (event.target === event.currentTarget) {
            closeAddStockModal();
        }
    }

    function updateAddStockPreview() {
        const select = document.getElementById('addStockMenuId');
        const amountInput = document.getElementById('addStockAmount');
        const currentEl = document.getElementById('previewCurrentStock');
        const totalEl = document.getElementById('previewTotalStock');
        if (!select || !amountInput || !currentEl || !totalEl) return;

        const selectedOpt = select.options[select.selectedIndex];
        if (!selectedOpt || !selectedOpt.value) {
            currentEl.textContent = '-';
            totalEl.textContent = '-';
            return;
        }

        const current = parseInt(selectedOpt.getAttribute('data-current-stock') || '0', 10);
        const addVal = Math.max(0, parseInt(amountInput.value || '0', 10));
        currentEl.textContent = current.toLocaleString('id-ID');
        totalEl.textContent = (current + addVal).toLocaleString('id-ID');
    }


    function openStockModal(id) {
        const modal = document.getElementById('stockModal-' + id);

        if (modal) {
            modal.classList.add('show');

            const input = modal.querySelector('input[name="stock"]');

            if (input) {
                input.focus();
            }
        }
    }

    function closeStockModal(id) {
        const modal = document.getElementById('stockModal-' + id);

        if (modal) {
            modal.classList.remove('show');
        }
    }

    function closeStockModalOutside(event, id) {
        if (event.target === event.currentTarget) {
            closeStockModal(id);
        }
    }

    // Menutup pop-up menggunakan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.show').forEach(function(modal) {
                modal.classList.remove('show');
            });
        }
    });

</script>

</body>
</html>
