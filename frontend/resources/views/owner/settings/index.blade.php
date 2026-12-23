<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - KEDAI KARO</title>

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
            padding: 16px 4px 16px 19px;
            gap: 5px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 236px;
            min-width: 236px;
            background: white;
            padding: 22px 10px;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 45px;
        }

        .logo img {
            width: 115px;
            height: 115px;
            object-fit: contain;
        }

        .restaurant-brand {
            font-family: Georgia, serif;
            font-size: 22px;
            font-style: italic;
            margin-top: -4px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 46px;
            padding: 8px;
            color: #42230f;
            text-decoration: none;
            font-size: 15px;
            border-radius: 7px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #fff0eb;
            color: #b99b8e;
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
            margin: 12px 10px;
        }

        .logout {
            color: #ff525b;
            font-weight: bold;
        }

        /* AREA KANAN */
        .main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .top-header {
            min-height: 82px;
            padding: 15px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            color: #42230f;
        }

        .top-header h1 {
            font-size: 27px;
            margin-bottom: 5px;
        }

        .top-header p {
            font-size: 12px;
            color: #ffffff;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }

        .header-date {
            font-size: 12px;
            white-space: nowrap;
        }

        .header-divider {
            height: 35px;
            border-left: 1px solid white;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            color: #42230f;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 12px;
        }

        .user-info {
            font-size: 12px;
        }

        .user-info small {
            display: block;
            margin-top: 2px;
            font-size: 10px;
        }

        /* PANEL PUTIH */
        .content-panel {
            flex: 1;
            background: white;
            border-radius: 6px;
            padding: 25px;
            margin-bottom: 12px;
            min-height: 560px;
        }

        /* TAB */
        .tabs {
            display: flex;
            align-items: center;
            gap: 28px;
            border-bottom: 1px solid #ede4df;
            margin-bottom: 24px;
            padding-left: 2px;
            flex-wrap: wrap;
        }

        .tab-button {
            border: none;
            background: transparent;
            color: #7c675b;
            font-size: 15px;
            padding: 10px 0 12px;
            cursor: pointer;
            position: relative;
        }

        .tab-button:hover {
            color: #42230f;
        }

        .tab-button.active {
            color: #42230f;
            font-weight: bold;
        }

        .tab-button.active::after {
            content: "";
            position: absolute;
            height: 2.5px;
            background: #76513b;
            bottom: -1px;
            left: 0;
            right: 0;
            border-radius: 2px;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* JUDUL SECTION */
        .section-heading {
            font-size: 17px;
            margin-bottom: 6px;
            color: #42230f;
        }

        .section-subtitle {
            font-size: 13px;
            color: #88776e;
            margin-bottom: 20px;
        }

        /* STATISTIK KELOLA AKUN */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #f6f0ee;
            padding: 18px 16px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-icon {
            font-size: 28px;
            width: 36px;
            text-align: center;
        }

        .stat-label {
            font-size: 12px;
            color: #6b564a;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: bold;
            color: #42230f;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .filter-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .filter-form .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 7px;
            font-weight: 600;
            color: #42230f;
        }

        .form-control {
            width: 100%;
            height: 39px;
            padding: 8px 12px;
            border: 1px solid #c8b5ac;
            border-radius: 8px;
            outline: none;
            color: #42230f;
            font-size: 13px;
            background: white;
        }

        .form-control:focus {
            border-color: #76513b;
        }

        .form-control[readonly] {
            background: #f6f2ef;
            color: #7c675b;
        }

        /* BUTTONS */
        button {
            cursor: pointer;
            border: none;
            border-radius: 7px;
            padding: 10px 16px;
            font-size: 13px;
        }

        .brown-button,
        .btn-save {
            background: #75513c;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px 18px;
            font-size: 13px;
            cursor: pointer;
        }

        .brown-button:hover,
        .btn-save:hover {
            background: #563c2c;
        }

        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e8ded8;
            color: #42230f;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .reset-button:hover {
            background: #daccc4;
        }

        .edit-button {
            background: #b8aaa5;
            color: white;
            padding: 8px 13px;
            font-size: 12px;
        }

        .edit-button:hover {
            background: #9f8f89;
        }

        .delete-button {
            background: #ed424d;
            color: white;
            padding: 8px 13px;
            font-size: 12px;
        }

        .delete-button:hover {
            background: #d1323d;
        }

        /* TABLE */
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
            padding: 13px 10px;
            text-align: left;
            color: #42230f;
        }

        td {
            padding: 13px 10px;
            border-bottom: 1px solid #e9e5e2;
            vertical-align: middle;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
        }

        .role-owner {
            background: #efe6e1;
            color: #6b422d;
        }

        .role-kasir {
            background: #e5efff;
            color: #2f5fa3;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #88776e;
        }

        .pagination {
            margin-top: 18px;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            z-index: 1100;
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
            max-width: 460px;
            border-radius: 12px;
            padding: 24px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .close-button {
            background: none;
            color: #777;
            font-size: 24px;
            padding: 0 6px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px;
        }

        /* AKUN SAYA */
        .account-content {
            max-width: 650px;
            padding: 4px 0;
        }

        .save-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* NOTIFIKASI */
        .notification-form {
            max-width: 850px;
        }

        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 10px;
            border-bottom: 1px solid #eee;
            gap: 20px;
        }

        .notification-item h3 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .notification-item p {
            font-size: 12px;
            color: #88776e;
        }

        .switch {
            width: 40px;
            height: 22px;
            accent-color: #895033;
            cursor: pointer;
            flex-shrink: 0;
        }

        .info-note {
            background: #f2f5fa;
            color: #4d6485;
            padding: 12px;
            border-radius: 6px;
            font-size: 12px;
            margin-top: 18px;
        }

        /* ALERT */
        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f6ec;
            color: #216b38;
        }

        .alert-danger {
            background: #fdeaea;
            color: #a12626;
        }

        .alert ul {
            margin: 8px 0 0 20px;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
                min-width: 190px;
            }
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 650px) {
            .dashboard {
                padding: 0;
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                min-width: 100%;
            }
            .logo {
                margin-bottom: 15px;
            }
            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }
            .top-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats,
            .filter-form {
                grid-template-columns: 1fr;
            }
            .content-panel {
                padding: 15px;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

@php
    $currentOwnerId = (int) (auth('owner')->id() ?? auth()->id());
    $resolvedTab = $activeTab ?? 'kelola-akun';
@endphp

<div class="dashboard">

    {{-- SIDEBAR --}}
    @include('partials.owner-sidebar', ['active' => 'settings'])

    {{-- AREA KANAN --}}
    <main class="main-content">

        {{-- HEADER --}}
        @include('partials.panel-header', [
            'title' => 'Pengaturan',
            'subtitle' => 'Kelola akun pengguna, akun pribadi, dan preferensi notifikasi',
            'role' => 'owner',
            'userName' => $user->name,
            'roleLabel' => ucfirst($user->role ?? 'Owner'),
        ])

        {{-- PANEL UTAMA --}}
        <div class="content-panel kk-page-surface">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TAB NAVIGASI --}}
            <div class="tabs">

                <button type="button"
                        class="tab-button {{ $resolvedTab === 'kelola-akun' ? 'active' : '' }}"
                        onclick="openTab('kelola-akun', this)">
                    Kelola Akun
                </button>

                <button type="button"
                        class="tab-button {{ $resolvedTab === 'akun' ? 'active' : '' }}"
                        onclick="openTab('akun', this)">
                    Akun Saya
                </button>

                <button type="button"
                        class="tab-button {{ $resolvedTab === 'notifikasi' ? 'active' : '' }}"
                        onclick="openTab('notifikasi', this)">
                    Notifikasi
                </button>

            </div>

            {{-- ================================= --}}
            {{-- TAB KELOLA AKUN --}}
            {{-- ================================= --}}

            <div id="kelola-akun" class="tab-content {{ $resolvedTab === 'kelola-akun' ? 'active' : '' }}">

                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div>
                            <div class="stat-label">Total Akun</div>
                            <div class="stat-value">{{ $totalUsers }}</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">👑</div>
                        <div>
                            <div class="stat-label">Akun Owner</div>
                            <div class="stat-value">{{ $ownerCount }}</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">🧾</div>
                        <div>
                            <div class="stat-label">Akun Kasir</div>
                            <div class="stat-value">{{ $kasirCount }}</div>
                        </div>
                    </div>
                </div>

                <div class="section-header">
                    <div>
                        <h2 class="section-heading">Daftar Akun Sistem</h2>
                        <p style="font-size:12px;color:#88776e;">Kelola akun Owner dan Kasir yang memiliki akses ke sistem Kedai Karo.</p>
                    </div>
                    <button type="button" class="brown-button" onclick="openUserModal('addUserModal')">
                        + Tambah Akun
                    </button>
                </div>

                <div class="filter-panel">
                    <form action="{{ route('settings.index') }}" method="GET" class="filter-form">
                        <input type="hidden" name="tab" value="kelola-akun">
                        <div class="form-group">
                            <label for="search">Cari Nama / Email</label>
                            <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Masukkan nama atau email...">
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" id="role" class="form-control">
                                <option value="">Semua Role</option>
                                <option value="Owner" {{ request('role') === 'Owner' ? 'selected' : '' }}>Owner</option>
                                <option value="Kasir" {{ request('role') === 'Kasir' ? 'selected' : '' }}>Kasir</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:7px;">
                            <button type="submit" class="brown-button">Cari</button>
                            <a href="{{ route('settings.index', ['tab' => 'kelola-akun']) }}" class="reset-button">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $u)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $u->name }}</strong>
                                        @if((int) $u->id === $currentOwnerId)
                                            <span style="font-size:10px;color:#23834d;font-weight:bold;">(Anda)</span>
                                        @endif
                                    </td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        <span class="role-badge {{ $u->role === 'Owner' ? 'role-owner' : 'role-kasir' }}">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td>{{ $u->created_at ? $u->created_at->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                            <button type="button" class="edit-button" onclick="openUserModal('editUserModal-{{ $u->id }}')">Edit</button>

                                            @if((int) $u->id !== $currentOwnerId)
                                                <form action="{{ route('owner.users.destroy', $u->id) }}" method="POST" data-confirm="Akun &quot;{{ $u->name }}&quot; ({{ $u->role }}) akan dihapus permanen." data-confirm-title="Hapus Akun?" data-confirm-ok="Ya, Hapus" data-confirm-variant="danger">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="delete-button">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="empty">Belum ada data akun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">{{ $users->appends(['tab' => 'kelola-akun'])->links() }}</div>

            </div>

            {{-- ================================= --}}
            {{-- TAB AKUN SAYA --}}
            {{-- ================================= --}}

            <div id="akun" class="tab-content {{ $resolvedTab === 'akun' ? 'active' : '' }}">

                <h2 class="section-heading">
                    Informasi Akun Saya
                </h2>

                <p class="section-subtitle">
                    Kelola informasi akun Owner yang sedang Anda gunakan.
                </p>

                <form action="{{ route('settings.account.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="account-content">

                        <div class="form-group">
                            <label>Nama Pengguna</label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Role Akun</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ $user->role }}"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label>Password Baru (Opsional)</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="6"
                                   placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   minlength="6"
                                   placeholder="Ulangi password baru">
                        </div>

                        <div class="save-area">
                            <button type="submit" class="btn-save">
                                💾 Simpan Informasi Akun
                            </button>
                        </div>

                    </div>

                </form>

            </div>

            {{-- ================================= --}}
            {{-- TAB NOTIFIKASI --}}
            {{-- ================================= --}}

            <div id="notifikasi" class="tab-content {{ $resolvedTab === 'notifikasi' ? 'active' : '' }}">

                <h2 class="section-heading">
                    Preferensi Notifikasi
                </h2>

                <p class="section-subtitle">
                    Atur pemberitahuan stok menipis yang diterima oleh akun Owner.
                </p>

                <form action="{{ route('settings.notifications.update') }}"
                      method="POST"
                      class="notification-form">

                    @csrf
                    @method('PUT')

                    {{-- STOK MENIPIS (UTAMA) --}}
                    <div class="notification-item" style="background:#fff9f2;border-radius:8px;padding:18px 14px;border:1px solid #f0dfd0;margin-bottom:10px;">
                        <div>
                            <h3>⚠️ Notifikasi Stok Menipis &amp; Habis</h3>
                            <p>Pemberitahuan otomatis pada lonceng dan halaman Notifikasi Owner ketika stok menu menipis (1–100) atau habis (0).</p>
                        </div>

                        <input type="checkbox"
                               name="notify_low_stock"
                               value="1"
                               class="switch"
                               {{ old('notify_low_stock', $user->notify_low_stock) ? 'checked' : '' }}>
                    </div>

                    <div class="info-note">
                        Notifikasi pada panel Owner difokuskan khusus untuk peringatan stok menipis/habis. Pilihan disimpan sesuai akun Owner yang sedang login.
                    </div>

                    <div class="save-area">
                        <button type="submit" class="btn-save">
                            💾 Simpan Pengaturan Notifikasi
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<!-- MODAL TAMBAH AKUN -->
<div class="modal" id="addUserModal" onclick="if(event.target===this) closeUserModal('addUserModal')">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Akun Baru</h3>
            <button type="button" class="close-button" onclick="closeUserModal('addUserModal')">&times;</button>
        </div>

        <form action="{{ route('owner.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="Kasir" {{ old('role') === 'Kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="Owner" {{ old('role') === 'Owner' ? 'selected' : '' }}>Owner</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" minlength="6" required>
            </div>

            <div class="modal-actions">
                <button type="button" class="reset-button" onclick="closeUserModal('addUserModal')">Batal</button>
                <button type="submit" class="brown-button">+ Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT AKUN -->
@foreach($users as $u)
<div class="modal" id="editUserModal-{{ $u->id }}" onclick="if(event.target===this) closeUserModal('editUserModal-{{ $u->id }}')">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Akun: {{ $u->name }}</h3>
            <button type="button" class="close-button" onclick="closeUserModal('editUserModal-{{ $u->id }}')">&times;</button>
        </div>

        <form action="{{ route('owner.users.update', $u->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ $u->name }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $u->email }}" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="Kasir" {{ $u->role === 'Kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="Owner" {{ $u->role === 'Owner' ? 'selected' : '' }}>Owner</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password Baru (Opsional)</label>
                <input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah password">
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control" minlength="6">
            </div>

            <div class="modal-actions">
                <button type="button" class="reset-button" onclick="closeUserModal('editUserModal-{{ $u->id }}')">Batal</button>
                <button type="submit" class="brown-button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
    function openTab(tabName, button) {
        document.querySelectorAll('.tab-content').forEach(function (tab) {
            tab.classList.remove('active');
        });

        document.querySelectorAll('.tab-button').forEach(function (btn) {
            btn.classList.remove('active');
        });

        const target = document.getElementById(tabName);
        if (target) target.classList.add('active');
        if (button) button.classList.add('active');
    }

    function openUserModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('show');
    }

    function closeUserModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove('show');
    }

    @if($errors->has('notify_new_orders') ||
        $errors->has('notify_low_stock') ||
        $errors->has('notify_successful_transactions') ||
        $errors->has('notify_daily_reports'))
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.querySelector('.tab-button[onclick*="notifikasi"]');
            if (btn) openTab('notifikasi', btn);
        });
    @endif
</script>

</body>
</html>
