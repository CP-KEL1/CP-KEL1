
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu dan Harga - KEDAI KARO</title>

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
        }

        .success {
            background: #d9f0dc;
            color: #236b32;
        }

        .error {
            background: #f8dddd;
            color: #a12d2d;
        }

        /* KARTU RINGKASAN */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 23px;
        }

        .stat-card {
            background: #f5f0ee;
            border-radius: 12px;
            padding: 20px;
            min-height: 110px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            font-size: 30px;
            width: 32px;
            text-align: center;
        }

        .stat-info {
            flex: 1;
        }

        .stat-info p {
            font-size: 13px;
            margin-bottom: 5px;
            color: #42230f;
        }

        .stat-info h2 {
            font-size: 23px;
            color: #42230f;
        }

        .stat-info small {
            display: block;
            font-size: 10px;
            color: #76513b;
            margin-top: 8px;
        }

        .stat-green h2 {
            color: #159447;
        }

        .stat-red h2 {
            color: #e84d5b;
        }

        .stat-orange h2 {
            color: #d58b19;
        }

        /* JUDUL DAFTAR */
        .section-title {
            font-size: 17px;
            margin-bottom: 17px;
        }

        /* PENCARIAN DAN FILTER */
        .filter-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 17px;
            margin-bottom: 22px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 12px;
            align-items: end;
        }

        .filter-group label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            height: 39px;
            padding: 9px 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            background: white;
            font-size: 13px;
            color: #42230f;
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
            background: #e8dfdb;
            color: #42230f;
        }

        .reset-button:hover {
            background: #d8cbc5;
        }

        /* TAB MENU DAN HARGA */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .tab {
            min-width: 100px;
            background: #f5eeeb;
            color: #42230f;
        }

        .tab.active {
            background: #76513b;
            color: white;
        }

        .add-button {
            margin-left: auto;
        }

        .table-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            width: 100%;
            max-width: 750px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            margin: 0;
        }

        .close-button {
            background: #eee;
            color: #42230f;
            font-size: 20px;
            padding: 5px 11px;
        }

        /* FORM MODAL */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
        }

        .form-group textarea {
            min-height: 85px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .cancel-button {
            background: #ddd;
            color: #42230f;
        }

        /* VARIAN MENU */
        .variant-section {
            background: #faf6f3;
            border: 1px solid #e6d9d0;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 14px;
        }

        .variant-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }

        .variant-section-header label {
            font-weight: bold;
            font-size: 13px;
            margin: 0;
            color: #42230f;
        }

        .variant-add-btn {
            background: #76513b;
            color: #fff;
            font-size: 12px;
            padding: 7px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .variant-add-btn:hover {
            background: #5f3f2d;
        }

        .variant-helper {
            display: block;
            color: #7b6659;
            font-size: 11.5px;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .variant-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .variant-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .variant-row input {
            flex: 1;
            padding: 9px 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            font-size: 13px;
            background: #fff;
        }

        .variant-remove-btn {
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 6px;
            border: 1px solid #f2cfd2;
            background: #fdebec;
            color: #c9333f;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .addon-row {
            display: grid;
            grid-template-columns: 1fr 135px 34px;
            gap: 8px;
            align-items: center;
        }

        .addon-row input {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            font-size: 13px;
            background: #fff;
        }

        .addon-disable-toggle {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #5c4234;
            margin-bottom: 10px;
            cursor: pointer;
            user-select: none;
        }

        .addon-disable-toggle input[type="checkbox"] {
            width: auto;
            margin: 0;
            accent-color: #76513b;
        }

        @media (max-width: 560px) {
            .addon-row {
                grid-template-columns: 1fr 105px 34px;
            }
        }

        .variant-remove-btn:hover {
            background: #f9d5d8;
        }

        .variant-empty-hint {
            font-size: 12px;
            font-style: italic;
            color: #8c7b71;
            padding: 6px 2px;
        }

        .variant-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            max-width: 190px;
        }

        .variant-chip {
            display: inline-block;
            background: #f3eae4;
            color: #5b3a29;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .variant-chip-more {
            background: #e9dfd8;
            color: #76513b;
        }

        /* TABEL */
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
        }

        .available {
            color: #20a53a;
            font-weight: bold;
        }

        .unavailable {
            color: #d73535;
            font-weight: bold;
        }

        .edit-button {
            background: #b8aaa5;
            color: white;
            margin-right: 5px;
        }

        .delete-button {
            background: #ed424d;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
        }

        .pagination button {
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid #ddd;
            background: white;
            color: #42230f;
            border-radius: 7px;
        }

        .pagination button:hover {
            background: #f5eeeb;
        }

        .pagination button.active {
            background: #76513b;
            color: white;
            border-color: #76513b;
        }

        .pagination button:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .pagination-info {
            text-align: right;
            margin-top: 18px;
            color: #777;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media(max-width: 1000px) {
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .stats-container {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                padding: 18px;
            }

            .table-heading {
                align-items: flex-start;
            }

            .add-button {
                margin-left: 0;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.owner-sidebar', ['active' => 'menus'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        @include('partials.panel-header', [
            'title' => 'Kelola Menu dan Harga',
            'subtitle' => 'Kelola menu makanan dan minuman serta harga yang ditampilkan di sistem KEDAI KARO.',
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

            <!-- KARTU RINGKASAN -->
            <div class="stats-container">

                <div class="stat-card">
                    <div class="stat-icon">🍽️</div>
                    <div class="stat-info">
                        <p>Total Menu</p>
                        <h2>{{ $menus->count() }}</h2>
                        <small>Seluruh menu terdaftar</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info stat-green">
                        <p>Menu Tersedia</p>
                        <h2>{{ $menus->where('availability_status', 'Tersedia')->count() }}</h2>
                        <small>Menu siap dipesan</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-info stat-orange">
                        <p>Menu Tidak Tersedia</p>
                        <h2>{{ $menus->where('availability_status', 'Tidak Tersedia')->count() }}</h2>
                        <small>Menu sedang tidak tersedia</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📂</div>
                    <div class="stat-info">
                        <p>Total Kategori</p>
                        <h2>{{ $categories->count() }}</h2>
                        <small>Kategori menu terdaftar</small>
                    </div>
                </div>

            </div>

            <!-- JUDUL DAFTAR MENU -->
            <h3 class="section-title">Daftar Menu</h3>

            <!-- PENCARIAN DAN FILTER -->
            <div class="filter-panel">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label for="searchMenu">Cari Nama Menu</label>
                        <input type="text"
                               id="searchMenu"
                               placeholder="Masukkan nama menu...">
                    </div>

                    <div class="filter-group">
                        <label for="filterCategory">Kategori</label>

                        <select id="filterCategory">
                            <option value="">Semua Kategori</option>

                            @foreach($allCategories as $category)
                                <option value="{{ strtolower($category->name) }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filterStatus">Status Ketersediaan</label>

                        <select id="filterStatus">
                            <option value="">Semua Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="tidak tersedia">Tidak Tersedia</option>
                            <option value="habis">Habis</option>
                        </select>
                    </div>

                    <button type="button"
                            class="brown-button"
                            onclick="applySearch()">
                        Cari
                    </button>

                    <button type="button"
                            class="reset-button"
                            onclick="resetSearch()">
                        Reset
                    </button>

                </div>

            </div>

            <!-- TAB DAN TOMBOL TAMBAH -->
            <div class="table-heading">

                <div class="tabs">

                    <button type="button"
                            class="tab active"
                            id="tabMenu"
                            onclick="showTab('menu')">
                        Menu
                    </button>

                    <button type="button"
                            class="tab"
                            id="tabHarga"
                            onclick="showTab('harga')">
                        Harga
                    </button>

                </div>

                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-left:auto;">
                    <a href="{{ route('catalog.index', isset($previewTable) && $previewTable ? ['meja' => $previewTable->qr_code] : []) }}"
                       target="_blank"
                       class="reset-button"
                       style="text-decoration:none; padding:11px 15px; border-radius:7px; font-size:13px;">
                        🔗 Lihat Katalog Customer
                    </a>

                    <button type="button"
                            class="brown-button add-button"
                            style="margin-left:0;"
                            onclick="openAddModal()">
                        + Tambah Menu
                    </button>
                </div>

            </div>

            <!-- TABEL MENU -->
            <div class="table-wrapper" id="menuTable">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Varian</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="menuRows">

                        @forelse($menus as $menu)

                            <tr id="menu-{{ $menu->id }}"
                                class="menu-row"
                                data-name="{{ strtolower($menu->name) }}"
                                data-category="{{ strtolower($menu->category->name ?? '') }}"
                                data-status="{{ strtolower($menu->availability_status) }}">

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($menu->image_path)
                                        <img src="{{ asset('storage/' . $menu->image_path) }}"
                                             alt="{{ $menu->name }}"
                                             style="width:44px;height:44px;object-fit:cover;border-radius:6px;">
                                    @else
                                        <span style="display:inline-flex;width:44px;height:44px;align-items:center;justify-content:center;background:#f5f0ee;border-radius:6px;">🍽️</span>
                                    @endif
                                </td>

                                <td>{{ $menu->name }}</td>

                                <td>
                                    {{ $menu->category->name ?? '-' }}
                                </td>

                                <td>
                                    @php
                                        $menuVariants = $menu->normalizedVariants();
                                    @endphp
                                    @if(!empty($menuVariants))
                                        <div class="variant-chips">
                                            @foreach(array_slice($menuVariants, 0, 3) as $variantLabel)
                                                <span class="variant-chip">{{ $variantLabel }}</span>
                                            @endforeach
                                            @if(count($menuVariants) > 3)
                                                <span class="variant-chip variant-chip-more">+{{ count($menuVariants) - 3 }} lainnya</span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color:#9a8a80;font-size:12px;">Default</span>
                                    @endif
                                </td>

                                <td>
                                    Rp{{ number_format($menu->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ number_format($menu->stock, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($menu->availability_status == 'Tersedia')
                                        <span class="available">Tersedia</span>
                                    @else
                                        <span class="unavailable">{{ $menu->availability_status }}</span>
                                    @endif
                                </td>

                                <td>

                                    <button type="button"
                                            class="edit-button"
                                            onclick="openEditModal({{ $menu->id }})">
                                        Edit
                                    </button>

                                    <form action="{{ route('menus.destroy', $menu->id) }}"
                                          method="POST"
                                          style="display:inline"
                                          data-confirm="Menu &quot;{{ $menu->name }}&quot; akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-title="Hapus Menu?"
                                          data-confirm-ok="Ya, Hapus"
                                          data-confirm-variant="danger">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="delete-button">
                                            Hapus
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr id="emptyMenuRow">
                                <td colspan="9" class="empty">
                                    Belum ada menu yang ditambahkan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <!-- PAGINATION MENU -->
            <div class="pagination" id="pagination"></div>

            <!-- TABEL HARGA -->
            <div class="table-wrapper"
                 id="hargaTable"
                 style="display:none">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga Sebelumnya</th>
                            <th>Harga Saat Ini</th>
                            <th>Update Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($menus as $menu)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $menu->name }}</td>
                                <td>{{ $menu->category->name ?? '-' }}</td>
                                <td>
                                    @if($menu->previous_price !== null)
                                        <span style="text-decoration:line-through;color:#8c7b71;">
                                            Rp{{ number_format($menu->previous_price, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span style="color:#999;">-</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>Rp{{ number_format($menu->price, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    {{ $menu->price_updated_at ? $menu->price_updated_at->locale('id')->diffForHumans() : 'Belum pernah diubah' }}
                                </td>
                                <td>
                                    <button type="button"
                                            class="edit-button"
                                            onclick="openPriceModal({{ $menu->id }}, @js($menu->name), {{ (float) $menu->price }})">
                                        Edit Harga
                                    </button>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data harga menu.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <!-- INFORMASI JUMLAH MENU -->
            <div class="pagination-info" id="paginationInfo">
                Menampilkan {{ $menus->count() }} menu
            </div>

        </section>
    </main>
</div>

<!-- MODAL TAMBAH MENU -->
<div class="modal-overlay"
     id="addModal"
     onclick="closeOutside(event, 'addModal')">

    <div class="modal-content">

        <div class="modal-header">
            <h3>Tambah Menu Baru</h3>

            <button type="button"
                    class="close-button"
                    onclick="closeModal('addModal')">
                ×
            </button>
        </div>

        <form action="{{ route('menus.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama menu"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>

                    <select name="category_id" required>
                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number"
                           name="price"
                           value="{{ old('price') }}"
                           min="0"
                           step="0.01"
                           required>
                </div>

                <div class="form-group">
                    <label>Stok Awal</label>
                    <input type="number"
                           name="stock"
                           value="{{ old('stock', 0) }}"
                           min="0"
                           required>
                </div>

                <div class="form-group">
                    <label>Status Ketersediaan</label>

                    <select name="availability_status" required>
                        <option value="Tersedia" {{ old('availability_status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Tidak Tersedia" {{ old('availability_status') == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                        <option value="Habis" {{ old('availability_status') == 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Foto Menu</label>
                    <input type="file"
                           name="image"
                           accept="image/*">
                    <small>Maksimal ukuran foto 2 MB.</small>
                </div>

            </div>

            <div class="form-group">
                <label>Deskripsi Menu</label>
                <textarea name="description"
                          placeholder="Masukkan deskripsi menu"></textarea>
            </div>

            <div class="variant-section">
                <div class="variant-section-header">
                    <label>Varian Menu (Opsional)</label>
                    <button type="button"
                            class="variant-add-btn"
                            onclick="addVariantRow('addVariantList')">
                        + Tambah Varian
                    </button>
                </div>
                <small class="variant-helper">
                    Contoh: Original, Pedas, Sedang, Dingin (Es), Panas. Jika dikosongkan, varian default kategori akan digunakan.
                </small>
                @php
                    $oldAddVariants = collect(old('variants', []))
                        ->filter(fn ($v) => is_string($v) && trim($v) !== '')
                        ->values()
                        ->all();
                @endphp
                <div class="variant-list" id="addVariantList">
                    @forelse($oldAddVariants as $oldVariant)
                        <div class="variant-row">
                            <input type="text"
                                   name="variants[]"
                                   value="{{ $oldVariant }}"
                                   maxlength="60"
                                   placeholder="Nama varian (contoh: Original, Pedas, Dingin)">
                            <button type="button"
                                    class="variant-remove-btn"
                                    onclick="removeVariantRow(this)"
                                    title="Hapus varian">×</button>
                        </div>
                    @empty
                        <div class="variant-empty-hint">
                            Belum ada varian ditambahkan. Klik "+ Tambah Varian" untuk menambahkan pilihan varian.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="variant-section">
                <div class="variant-section-header">
                    <label>Opsi Tambahan / Add-ons (Opsional)</label>
                    <button type="button"
                            class="variant-add-btn"
                            onclick="addAddonRow('addAddonList')">
                        + Tambah Opsi
                    </button>
                </div>
                <small class="variant-helper">
                    Contoh: Telur (+3000), Keju (+5000), Extra Es (+1000). Jika dikosongkan, opsi tambahan default kategori akan digunakan.
                </small>
                <label class="addon-disable-toggle">
                    <input type="checkbox"
                           name="disable_addons"
                           value="1"
                           {{ old('disable_addons') ? 'checked' : '' }}>
                    <span>Sembunyikan opsi tambahan untuk menu ini</span>
                </label>
                @php
                    $oldAddAddonNames = old('addon_names', []);
                    $oldAddAddonPrices = old('addon_prices', []);
                    $oldAddAddons = [];
                    if (is_array($oldAddAddonNames)) {
                        foreach ($oldAddAddonNames as $idx => $aName) {
                            if (is_string($aName) && trim($aName) !== '') {
                                $oldAddAddons[] = [
                                    'name' => trim($aName),
                                    'price' => is_array($oldAddAddonPrices) && is_numeric($oldAddAddonPrices[$idx] ?? null) ? (int) $oldAddAddonPrices[$idx] : 0,
                                ];
                            }
                        }
                    }
                @endphp
                <div class="variant-list" id="addAddonList">
                    @forelse($oldAddAddons as $oldAddon)
                        <div class="addon-row">
                            <input type="text"
                                   name="addon_names[]"
                                   value="{{ $oldAddon['name'] }}"
                                   maxlength="60"
                                   placeholder="Nama opsi (contoh: Telur, Keju)">
                            <input type="number"
                                   name="addon_prices[]"
                                   value="{{ $oldAddon['price'] }}"
                                   min="0"
                                   step="500"
                                   placeholder="Harga (Rp)">
                            <button type="button"
                                    class="variant-remove-btn"
                                    onclick="removeAddonRow(this)"
                                    title="Hapus opsi">×</button>
                        </div>
                    @empty
                        <div class="variant-empty-hint">
                            Belum ada opsi tambahan khusus. Klik "+ Tambah Opsi" untuk menambahkan.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="form-actions">

                <button type="submit" class="brown-button">
                    Simpan Menu
                </button>

                <button type="button"
                        class="cancel-button"
                        onclick="closeModal('addModal')">
                    Batal
                </button>

            </div>

        </form>

    </div>
</div>

<!-- MODAL EDIT MENU -->
@foreach($menus as $menu)

<div class="modal-overlay"
     id="editModal-{{ $menu->id }}"
     onclick="closeOutside(event, 'editModal-{{ $menu->id }}')">

    <div class="modal-content">

        <div class="modal-header">
            <h3>Edit Menu: {{ $menu->name }}</h3>

            <button type="button"
                    class="close-button"
                    onclick="closeModal('editModal-{{ $menu->id }}')">
                ×
            </button>
        </div>

        <form action="{{ route('menus.update', $menu->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text"
                           name="name"
                           value="{{ $menu->name }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>

                    <select name="category_id" required>

                        @foreach($allCategories as $category)
                            <option value="{{ $category->id }}"
                                {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}{{ $category->status !== 'Aktif' ? ' (Nonaktif)' : '' }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number"
                           name="price"
                           value="{{ $menu->price }}"
                           min="0"
                           step="0.01"
                           required>
                </div>

                <div class="form-group">
                    <label>Status Ketersediaan</label>

                    <select name="availability_status" required>

                        <option value="Tersedia"
                            {{ $menu->availability_status == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="Tidak Tersedia"
                            {{ $menu->availability_status == 'Tidak Tersedia' ? 'selected' : '' }}>
                            Tidak Tersedia
                        </option>

                        <option value="Habis"
                            {{ $menu->availability_status == 'Habis' ? 'selected' : '' }}>
                            Habis
                        </option>

                    </select>
                </div>

                <div class="form-group">
                    <label>Foto Menu</label>
                    <input type="file"
                           name="image"
                           accept="image/*">

                    @if($menu->image_path)
                        <small>Foto saat ini: {{ basename($menu->image_path) }}</small>
                    @endif
                </div>

            </div>

            <div class="form-group">
                <label>Deskripsi Menu</label>
                <textarea name="description"
                          placeholder="Masukkan deskripsi menu">{{ $menu->description }}</textarea>
            </div>

            <div class="variant-section">
                <div class="variant-section-header">
                    <label>Varian Menu (Opsional)</label>
                    <button type="button"
                            class="variant-add-btn"
                            onclick="addVariantRow('editVariantList-{{ $menu->id }}')">
                        + Tambah Varian
                    </button>
                </div>
                <small class="variant-helper">
                    Contoh: Original, Pedas, Sedang, Dingin (Es), Panas. Jika dikosongkan, varian default kategori akan digunakan.
                </small>
                @php
                    $editVariants = $menu->normalizedVariants();
                @endphp
                <div class="variant-list" id="editVariantList-{{ $menu->id }}">
                    @forelse($editVariants as $variant)
                        <div class="variant-row">
                            <input type="text"
                                   name="variants[]"
                                   value="{{ $variant }}"
                                   maxlength="60"
                                   placeholder="Nama varian (contoh: Pedas, Dingin)">
                            <button type="button"
                                    class="variant-remove-btn"
                                    onclick="removeVariantRow(this)"
                                    title="Hapus varian">×</button>
                        </div>
                    @empty
                        <div class="variant-empty-hint">
                            Belum ada varian ditambahkan. Klik "+ Tambah Varian" untuk menambahkan pilihan varian.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="variant-section">
                <div class="variant-section-header">
                    <label>Opsi Tambahan / Add-ons (Opsional)</label>
                    <button type="button"
                            class="variant-add-btn"
                            onclick="addAddonRow('editAddonList-{{ $menu->id }}')">
                        + Tambah Opsi
                    </button>
                </div>
                <small class="variant-helper">
                    Contoh: Telur (+3000), Keju (+5000), Extra Es (+1000). Jika dikosongkan, opsi tambahan default kategori akan digunakan.
                </small>
                <label class="addon-disable-toggle">
                    <input type="checkbox"
                           name="disable_addons"
                           value="1"
                           {{ $menu->addonsDisabled() ? 'checked' : '' }}>
                    <span>Sembunyikan opsi tambahan untuk menu ini</span>
                </label>
                @php
                    $editAddons = $menu->normalizedAddons();
                @endphp
                <div class="variant-list" id="editAddonList-{{ $menu->id }}">
                    @forelse($editAddons as $addon)
                        <div class="addon-row">
                            <input type="text"
                                   name="addon_names[]"
                                   value="{{ $addon['name'] }}"
                                   maxlength="60"
                                   placeholder="Nama opsi (contoh: Telur, Keju)">
                            <input type="number"
                                   name="addon_prices[]"
                                   value="{{ $addon['price'] }}"
                                   min="0"
                                   step="500"
                                   placeholder="Harga (Rp)">
                            <button type="button"
                                    class="variant-remove-btn"
                                    onclick="removeAddonRow(this)"
                                    title="Hapus opsi">×</button>
                        </div>
                    @empty
                        <div class="variant-empty-hint">
                            Belum ada opsi tambahan khusus. Klik "+ Tambah Opsi" untuk menambahkan.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="form-actions">

                <button type="submit" class="brown-button">
                    Simpan Perubahan
                </button>

                <button type="button"
                        class="cancel-button"
                        onclick="closeModal('editModal-{{ $menu->id }}')">
                    Batal
                </button>

            </div>

        </form>

    </div>
</div>

@endforeach

<!-- MODAL EDIT CEPAT HARGA -->
<div class="modal-overlay" id="priceModal" onclick="closeOutside(event, 'priceModal')">
    <div class="modal-content" style="max-width:450px;">
        <div class="modal-header">
            <h3 id="priceModalTitle">Update Harga Menu</h3>
            <button type="button" class="close-button" onclick="closeModal('priceModal')">×</button>
        </div>

        <form id="priceModalForm" method="POST" action="">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Harga Baru (Rp)</label>
                <input type="number" id="priceModalInput" name="price" min="0" step="0.01" required>
                <small style="color:#76513b;display:block;margin-top:6px;">
                    Perubahan harga akan otomatis tampil di katalog Customer secara real-time.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="brown-button">Simpan Harga Baru</button>
                <button type="button" class="cancel-button" onclick="closeModal('priceModal')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>

    // KELOLA INPUT VARIAN DINAMIS (TAMBAH & EDIT MENU)
    function bindVariantInputKeydown(input, listId) {
        if (!input || input.dataset.variantKeyBound === '1') return;
        input.dataset.variantKeyBound = '1';

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                addVariantRow(listId, '');
            }
        });
    }

    function addVariantRow(listId, initialValue = '') {
        const list = document.getElementById(listId);
        if (!list) return;

        const hint = list.querySelector('.variant-empty-hint');
        if (hint) {
            hint.remove();
        }

        const row = document.createElement('div');
        row.className = 'variant-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'variants[]';
        input.maxLength = 60;
        input.value = initialValue;
        input.placeholder = 'Nama varian (contoh: Original, Pedas, Dingin)';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'variant-remove-btn';
        removeBtn.title = 'Hapus varian';
        removeBtn.textContent = '×';
        removeBtn.onclick = function () {
            removeVariantRow(removeBtn);
        };

        row.appendChild(input);
        row.appendChild(removeBtn);
        list.appendChild(row);

        bindVariantInputKeydown(input, listId);
        input.focus();
    }

    function removeVariantRow(btn) {
        const row = btn.closest('.variant-row');
        if (!row) return;
        const list = row.parentElement;
        row.remove();

        if (list && list.querySelectorAll('.variant-row').length === 0) {
            const hint = document.createElement('div');
            hint.className = 'variant-empty-hint';
            hint.textContent = 'Belum ada varian ditambahkan. Klik "+ Tambah Varian" untuk menambahkan pilihan varian.';
            list.appendChild(hint);
        }
    }

    function addAddonRow(listId, initialName = '', initialPrice = '') {
        const list = document.getElementById(listId);
        if (!list) return;

        const hint = list.querySelector('.variant-empty-hint');
        if (hint) {
            hint.remove();
        }

        const row = document.createElement('div');
        row.className = 'addon-row';

        const nameInput = document.createElement('input');
        nameInput.type = 'text';
        nameInput.name = 'addon_names[]';
        nameInput.maxLength = 60;
        nameInput.value = initialName;
        nameInput.placeholder = 'Nama opsi (contoh: Telur, Keju)';

        const priceInput = document.createElement('input');
        priceInput.type = 'number';
        priceInput.name = 'addon_prices[]';
        priceInput.min = '0';
        priceInput.step = '500';
        priceInput.value = initialPrice;
        priceInput.placeholder = 'Harga (Rp)';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'variant-remove-btn';
        removeBtn.title = 'Hapus opsi';
        removeBtn.textContent = '×';
        removeBtn.onclick = function () {
            removeAddonRow(removeBtn);
        };

        row.appendChild(nameInput);
        row.appendChild(priceInput);
        row.appendChild(removeBtn);
        list.appendChild(row);

        nameInput.focus();
    }

    function removeAddonRow(btn) {
        const row = btn.closest('.addon-row');
        if (!row) return;
        const list = row.parentElement;
        row.remove();

        if (list && list.querySelectorAll('.addon-row').length === 0) {
            const hint = document.createElement('div');
            hint.className = 'variant-empty-hint';
            hint.textContent = 'Belum ada opsi tambahan khusus. Klik "+ Tambah Opsi" untuk menambahkan.';
            list.appendChild(hint);
        }
    }

    document.querySelectorAll('.variant-list').forEach(function (list) {
        const listId = list.id;
        list.querySelectorAll('.variant-row input').forEach(function (input) {
            bindVariantInputKeydown(input, listId);
        });
    });

    function openPriceModal(menuId, menuName, currentPrice) {
        const modal = document.getElementById('priceModal');
        const form = document.getElementById('priceModalForm');
        const title = document.getElementById('priceModalTitle');
        const input = document.getElementById('priceModalInput');

        form.action = @json(url('/owner/menus')) + '/' + menuId + '/price';
        title.textContent = 'Edit Harga: ' + menuName;
        input.value = currentPrice;
        modal.classList.add('show');
        input.focus();
    }

    // MODAL TAMBAH
    function openAddModal() {
        document.getElementById('addModal').classList.add('show');
    }

    // MODAL EDIT
    function openEditModal(id) {
        document.getElementById('editModal-' + id).classList.add('show');
    }

    // TUTUP MODAL
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    // KLIK AREA LUAR MODAL
    function closeOutside(event, modalId) {
        if (event.target.id === modalId) {
            closeModal(modalId);
        }
    }

    // TOMBOL ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.show').forEach(modal => {
                modal.classList.remove('show');
            });
        }
    });

    // STATE HALAMAN & TAB (agar tetap di halaman yang sama setelah edit / refresh)
    const PAGE_STORAGE_KEY = 'kk_owner_menus_page';
    const TAB_STORAGE_KEY = 'kk_owner_menus_tab';

    const initialParams = new URLSearchParams(window.location.search);
    let currentTab = initialParams.get('tab') || sessionStorage.getItem(TAB_STORAGE_KEY) || 'menu';
    if (currentTab !== 'menu' && currentTab !== 'harga') {
        currentTab = 'menu';
    }

    const rawSavedPage = parseInt(initialParams.get('page') || sessionStorage.getItem(PAGE_STORAGE_KEY) || '1', 10);
    let currentPage = (!isNaN(rawSavedPage) && rawSavedPage >= 1) ? rawSavedPage : 1;
    const perPage = 6;

    function syncPageState() {
        try {
            sessionStorage.setItem(PAGE_STORAGE_KEY, String(currentPage));
            sessionStorage.setItem(TAB_STORAGE_KEY, currentTab);
        } catch (e) {}

        const url = new URL(window.location.href);
        if (currentPage > 1) {
            url.searchParams.set('page', String(currentPage));
        } else {
            url.searchParams.delete('page');
        }

        if (currentTab === 'harga') {
            url.searchParams.set('tab', 'harga');
        } else {
            url.searchParams.delete('tab');
        }

        window.history.replaceState(null, '', url.pathname + url.search + url.hash);
    }

    // TAB MENU DAN HARGA
    function showTab(tab) {
        currentTab = tab === 'harga' ? 'harga' : 'menu';

        const menuTable = document.getElementById('menuTable');
        const hargaTable = document.getElementById('hargaTable');
        const pagination = document.getElementById('pagination');
        const info = document.getElementById('paginationInfo');
        const addButton = document.querySelector('.add-button');

        document.getElementById('tabMenu')
            .classList.toggle('active', currentTab === 'menu');

        document.getElementById('tabHarga')
            .classList.toggle('active', currentTab === 'harga');

        menuTable.style.display = currentTab === 'menu' ? 'block' : 'none';
        hargaTable.style.display = currentTab === 'harga' ? 'block' : 'none';
        pagination.style.display = currentTab === 'menu' ? 'flex' : 'none';
        info.style.display = currentTab === 'menu' ? 'block' : 'none';
        addButton.style.display = currentTab === 'menu' ? 'block' : 'none';

        syncPageState();
    }

    // Saat menambah menu baru, arahkan kembali ke halaman 1 agar menu terbaru langsung terlihat
    const addMenuForm = document.querySelector('#addModal form');
    if (addMenuForm) {
        addMenuForm.addEventListener('submit', function () {
            currentPage = 1;
            currentTab = 'menu';
            try {
                sessionStorage.setItem(PAGE_STORAGE_KEY, '1');
                sessionStorage.setItem(TAB_STORAGE_KEY, 'menu');
            } catch (e) {}
        });
    }

    // TOMBOL CARI
    function applySearch() {
        currentPage = 1;
        filterMenus();
    }

    // RESET FILTER
    function resetSearch() {

        document.getElementById('searchMenu').value = '';
        document.getElementById('filterCategory').value = '';
        document.getElementById('filterStatus').value = '';

        currentPage = 1;
        filterMenus();
    }

    // PENCARIAN LANGSUNG SAAT MENGETIK
    document.getElementById('searchMenu').addEventListener('input', function () {
        currentPage = 1;
        filterMenus();
    });

    // FILTER KATEGORI
    document.getElementById('filterCategory').addEventListener('change', function () {
        currentPage = 1;
        filterMenus();
    });

    // FILTER STATUS
    document.getElementById('filterStatus').addEventListener('change', function () {
        currentPage = 1;
        filterMenus();
    });

    // FILTER DAN PAGINATION
    function filterMenus() {

        const search = document.getElementById('searchMenu').value.toLowerCase();
        const category = document.getElementById('filterCategory').value;
        const status = document.getElementById('filterStatus').value;

        const rows = Array.from(document.querySelectorAll('.menu-row'));

        const filteredRows = rows.filter(row => {

            const name = row.dataset.name;
            const rowCategory = row.dataset.category;
            const rowStatus = row.dataset.status;

            return name.includes(search) &&
                (category === '' || rowCategory === category) &&
                (status === '' || rowStatus === status);
        });

        const totalPages = Math.ceil(filteredRows.length / perPage);

        if (totalPages > 0 && currentPage > totalPages) {
            currentPage = totalPages;
        } else if (totalPages === 0) {
            currentPage = 1;
        }

        syncPageState();

        rows.forEach(row => {
            row.style.display = 'none';
        });

        const start = (currentPage - 1) * perPage;
        const visibleRows = filteredRows.slice(start, start + perPage);

        visibleRows.forEach(row => {
            row.style.display = '';
        });

        const emptyRow = document.getElementById('emptyMenuRow');
        const noSearchResult = document.getElementById('noSearchResult');

        if (emptyRow) {
            emptyRow.style.display = 'none';
        }

        if (noSearchResult) {
            noSearchResult.remove();
        }

        if (filteredRows.length === 0) {

            const newRow = document.createElement('tr');
            newRow.id = 'noSearchResult';

            newRow.innerHTML = `
                <td colspan="9" class="empty">
                    ${rows.length === 0
                        ? 'Belum ada menu yang ditambahkan.'
                        : 'Menu yang dicari tidak ditemukan.'}
                </td>
            `;

            document.getElementById('menuRows').appendChild(newRow);
        }

        renderPagination(totalPages);

        const info = document.getElementById('paginationInfo');

        if (filteredRows.length > 0) {

            const firstNumber = start + 1;
            const lastNumber = Math.min(start + perPage, filteredRows.length);

            info.textContent =
                'Menampilkan ' + firstNumber +
                '-' + lastNumber +
                ' dari ' + filteredRows.length + ' menu';

        } else {

            info.textContent = 'Menampilkan 0 menu';

        }
    }

    // MEMBUAT TOMBOL PAGINATION
    function renderPagination(totalPages) {

        const pagination = document.getElementById('pagination');

        pagination.innerHTML = '';

        if (totalPages <= 1) {
            return;
        }

        const previousButton = document.createElement('button');

        previousButton.textContent = '‹';
        previousButton.disabled = currentPage === 1;

        previousButton.onclick = function () {
            if (currentPage > 1) {
                currentPage--;
                filterMenus();
            }
        };

        pagination.appendChild(previousButton);

        for (let page = 1; page <= totalPages; page++) {

            const button = document.createElement('button');

            button.textContent = page;

            if (page === currentPage) {
                button.classList.add('active');
            }

            button.onclick = function () {
                currentPage = page;
                filterMenus();
            };

            pagination.appendChild(button);
        }

        const nextButton = document.createElement('button');

        nextButton.textContent = '›';
        nextButton.disabled = currentPage === totalPages;

        nextButton.onclick = function () {
            if (currentPage < totalPages) {
                currentPage++;
                filterMenus();
            }
        };

        pagination.appendChild(nextButton);
    }

    // JALANKAN FILTER & RESTORE TAB SAAT HALAMAN DIBUKA
    filterMenus();
    if (currentTab === 'harga') {
        showTab('harga');
    }

</script>

</body>
</html>
