<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - KEDAI KARO</title>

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

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 17px 8px;
        }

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

        .content {
            background: white;
            border-radius: 5px;
            min-height: calc(100vh - 105px);
            padding: 22px;
        }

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

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #f6f0ee;
            padding: 18px 15px;
            border-radius: 10px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-icon {
            font-size: 29px;
            width: 38px;
            text-align: center;
        }

        .stat-label {
            font-size: 12px;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 23px;
            font-weight: bold;
        }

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

        .filter-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 17px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 12px;
            align-items: end;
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
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            outline: none;
            background: white;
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

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-aktif {
            background: #d9f2e4;
            color: #23834d;
        }

        .badge-nonaktif {
            background: #f8dddd;
            color: #c03939;
        }

        .edit-button {
            background: #b8aaa5;
            color: white;
            padding: 8px 13px;
        }

        .delete-button {
            background: #ed424d;
            color: white;
            padding: 8px 13px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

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
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .close-button {
            background: none;
            color: #777;
            font-size: 25px;
            padding: 0 5px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px;
        }

        .cancel-button {
            background: #e8ded8;
            color: #42230f;
        }

        @media(max-width: 750px) {
            .dashboard { flex-direction: column; }
            .sidebar { width: 100%; min-width: 0; }
            .logo img { width: 100px; height: 100px; }
            .sidebar-menu { display: grid; grid-template-columns: repeat(2, 1fr); }
            .header { flex-direction: column; align-items: flex-start; }
            .stats { grid-template-columns: 1fr; }
            .filter-form { grid-template-columns: 1fr; }
        }
    </style>
    @include('partials.panel-theme')
</head>
<body>

<div class="dashboard">
    @include('partials.owner-sidebar', ['active' => 'categories'])

    <main class="main-content">
        @include('partials.panel-header', [
            'title' => 'Kelola Kategori Menu',
            'subtitle' => 'Kelola kategori makanan dan minuman yang tampil di menu dan stok KEDAI KARO.',
            'role' => 'owner',
        ])

        <section class="content kk-page-surface">
            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon">📂</div>
                    <div>
                        <div class="stat-label">Total Kategori</div>
                        <div class="stat-value">{{ number_format($totalCategories, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div>
                        <div class="stat-label">Kategori Aktif</div>
                        <div class="stat-value" style="color:#23834d;">{{ number_format($activeCategories, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⏸️</div>
                    <div>
                        <div class="stat-label">Kategori Nonaktif</div>
                        <div class="stat-value" style="color:#c03939;">{{ number_format($inactiveCategories, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="section-header">
                <h3>Daftar Kategori Menu</h3>

                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                    <button type="button" class="brown-button" onclick="openCatModal('addCategoryModal')">
                        + Tambah Kategori
                    </button>

                    <a href="{{ route('stock.index') }}" class="reset-button">
                        📦 Ke Kelola Stok
                    </a>
                </div>
            </div>

            <div class="filter-panel">
                <form action="{{ route('categories.index') }}" method="GET" class="filter-form">
                    <div class="form-group">
                        <label for="search">Cari Nama Kategori</label>
                        <input type="text" id="search" name="search" placeholder="Masukkan nama kategori..." value="{{ request('search') }}">
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div style="display:flex;gap:7px;">
                        <button type="submit" class="brown-button">Cari</button>
                        <a href="{{ route('categories.index') }}" class="reset-button">Reset</a>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Menu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ $category->menus_count }} menu</td>
                                <td>
                                    <span class="status-badge {{ $category->status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                        {{ $category->status }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <button type="button"
                                                class="edit-button"
                                                onclick="openCatModal('editCategoryModal-{{ $category->id }}')">
                                            Edit
                                        </button>

                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                              method="POST"
                                              data-confirm="Kategori &quot;{{ $category->name }}&quot; akan dihapus permanen. Pastikan tidak ada menu yang menggunakan kategori ini."
                                              data-confirm-title="Hapus Kategori?"
                                              data-confirm-ok="Ya, Hapus"
                                              data-confirm-variant="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-button">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">Belum ada kategori menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div class="modal" id="addCategoryModal" onclick="if(event.target===this) closeCatModal('addCategoryModal')">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Kategori Baru</h3>
            <button type="button" class="close-button" onclick="closeCatModal('addCategoryModal')">&times;</button>
        </div>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Makanan, Minuman" maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Status Kategori</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" onclick="closeCatModal('addCategoryModal')">Batal</button>
                <button type="submit" class="brown-button">+ Tambah Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
@foreach($categories as $category)
<div class="modal" id="editCategoryModal-{{ $category->id }}" onclick="if(event.target===this) closeCatModal('editCategoryModal-{{ $category->id }}')">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Kategori</h3>
            <button type="button" class="close-button" onclick="closeCatModal('editCategoryModal-{{ $category->id }}')">&times;</button>
        </div>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" value="{{ $category->name }}" maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Aktif" {{ $category->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $category->status === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" onclick="closeCatModal('editCategoryModal-{{ $category->id }}')">Batal</button>
                <button type="submit" class="brown-button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
    function openCatModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('show');
    }

    function closeCatModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove('show');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.show').forEach(function (m) {
                m.classList.remove('show');
            });
        }
    });
</script>

</body>
</html>
