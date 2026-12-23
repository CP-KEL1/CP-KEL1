
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola QR Meja - KEDAI KARO</title>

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
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: #fff;
            border: 1px solid #e8ded8;
            border-radius: 9px;
            box-shadow: 0 2px 7px rgba(66, 35, 15, 0.06);
        }

        .summary-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .summary-icon.total {
            background: #f3e8df;
        }

        .summary-icon.used {
            background: #e1f0e4;
        }

        .summary-icon.unused {
            background: #fff0d9;
        }

        .summary-info p {
            color: #806c5d;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .summary-info h3 {
            font-size: 25px;
            color: #42230f;
        }

        /* TOMBOL */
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

        .green-button {
            background: #456b50;
            color: white;
        }

        .edit-button {
            background: #b58a52;
            color: white;
        }

        .delete-button {
            background: #ed424d;
            color: white;
        }

        /* FORM TAMBAH MEJA */
        .form-panel {
            background: #f8f4f1;
            border: 1px solid #e4d8d0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 22px;
        }

        .form-panel h3 {
            margin-bottom: 15px;
        }

        .form-row {
            display: flex;
            align-items: flex-end;
            gap: 12px;
        }

        .form-group {
            flex: 1;
            min-width: 0;
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8c8bc;
            border-radius: 6px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #8b6045;
        }

        .form-row button {
            height: 40px;
            white-space: nowrap;
        }

        .info {
            color: #806c5d;
            font-size: 12px;
            margin-top: 10px;
        }

        /* JUDUL DAFTAR MEJA */
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .table-header h3 {
            font-size: 18px;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .qr-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .qr-image {
            width: 115px;
            height: 115px;
            padding: 6px;
            background: white;
            border: 1px solid #e4d8d0;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .qr-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .qr-code {
            display: inline-block;
            background: #f5eeeb;
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 11px;
            word-break: break-all;
            max-width: 160px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .actions button {
            padding: 9px 13px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        /* MODAL EDIT */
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
            max-width: 480px;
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
            font-size: 18px;
        }

        .close-button {
            background: #eee;
            color: #42230f;
            font-size: 20px;
            padding: 5px 11px;
        }

        .modal-content .form-group {
            margin-bottom: 18px;
        }

        .modal-content .form-actions {
            display: flex;
            gap: 8px;
        }

        .cancel-button {
            background: #ddd;
            color: #42230f;
        }

        /* RESPONSIVE */
        @media(max-width: 950px) {
            .summary-cards {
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

            .summary-cards {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .form-row {
                flex-direction: column;
                align-items: stretch;
            }

            .form-row button {
                width: 100%;
            }

            .modal-content {
                padding: 18px;
            }
        }

        /* TAMPILAN CETAK */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .sidebar,
            .header,
            .form-card,
            .summary-cards,
            .print-all,
            .actions,
            .alert,
            .modal-overlay {
                display: none !important;
            }

            .dashboard {
                display: block;
            }

            .main-content {
                padding: 0;
            }

            .content {
                min-height: 0;
                padding: 0;
                border-radius: 0;
            }

            .table-header {
                margin-bottom: 15px;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
            }

            th,
            td {
                border: 1px solid #ddd;
            }

            th:last-child,
            td:last-child {
                display: none;
            }

            .qr-image {
                width: 140px;
                height: 140px;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
    @include('partials.panel-theme')
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    @include('partials.owner-sidebar', ['active' => 'tables'])

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        @include('partials.panel-header', [
            'title' => 'Kelola QR Meja',
            'subtitle' => 'Kelola data meja dan identitas QR Code KEDAI KARO.',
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
            <div class="summary-cards">

                <div class="summary-card">
                    <div class="summary-icon total">🪑</div>

                    <div class="summary-info">
                        <p>Total Meja</p>
                        <h3>{{ $totalTables }}</h3>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon used">✅</div>

                    <div class="summary-info">
                        <p>Meja Digunakan</p>
                        <h3>{{ $usedTables }}</h3>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon unused">⏳</div>

                    <div class="summary-info">
                        <p>Meja Belum Digunakan</p>
                        <h3>{{ $unusedTables }}</h3>
                    </div>
                </div>

            </div>

            <!-- FORM TAMBAH MEJA -->
            <div class="form-panel form-card">

                <h3>Tambah Meja Baru</h3>

                <form action="{{ route('tables.store') }}" method="POST">
                    @csrf

                    <div class="form-row">

                        <div class="form-group">
                            <label>Nomor Meja</label>

                            <input
                                type="text"
                                name="table_number"
                                placeholder="Contoh: Meja 01"
                                value="{{ old('table_number') }}"
                                maxlength="20"
                                required
                            >
                        </div>

                        <button type="submit" class="brown-button">
                            + Tambah Meja
                        </button>

                    </div>

                    <p class="info">
                        Kode QR akan dibuat secara otomatis ketika meja ditambahkan.
                    </p>

                </form>

            </div>

            <!-- DAFTAR MEJA -->
            <div class="table-section">

                <div class="table-header" style="gap:10px;flex-wrap:wrap;">

                    <h3>Daftar Meja Kedai Karo</h3>

                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        <form action="{{ route('tables.index') }}" method="GET" style="display:flex;gap:6px;align-items:center;">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nomor meja..."
                                   style="padding:9px 12px;border:1px solid #d8c8bc;border-radius:6px;font-size:13px;">
                            <button type="submit" class="brown-button" style="padding:9px 14px;">Cari</button>
                            @if(request('search'))
                                <a href="{{ route('tables.index') }}" style="padding:9px 12px;background:#e8ded8;color:#42230f;border-radius:6px;text-decoration:none;font-size:12px;">Reset</a>
                            @endif
                        </form>

                        @if($tables->count() > 0)
                            <button type="button"
                                    class="green-button print-all"
                                    onclick="window.print()">
                                Cetak Semua QR Meja
                            </button>
                        @endif
                    </div>

                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Meja</th>
                                <th>QR Code</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($tables as $table)

                                <tr id="table-row-{{ $table->id }}">

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $table->table_number }}</strong>
                                    </td>

                                    <td>
                                        <div class="qr-container">

                                            <div class="qr-image">
                                                <img
                                                    src="{{ $table->qr_image }}"
                                                    alt="QR Code {{ $table->table_number }}"
                                                >
                                            </div>

                                            <span class="qr-code">
                                                {{ $table->qr_code }}
                                            </span>

                                        </div>
                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a href="{{ route('customer.home', ['qr_code' => $table->qr_code]) }}"
                                               target="_blank"
                                               class="green-button"
                                               style="text-decoration:none;background:#76513b;">
                                                🔗 Buka Link
                                            </a>

                                            <button
                                                type="button"
                                                class="green-button"
                                                onclick="printQR('{{ $table->id }}')"
                                            >
                                                Cetak QR
                                            </button>

                                            <button
                                                type="button"
                                                class="edit-button"
                                                onclick="openEditModal('{{ $table->id }}')"
                                            >
                                                Edit
                                            </button>

                                            <form
                                                action="{{ route('tables.regenerate-qr', $table->id) }}"
                                                method="POST"
                                                data-confirm="Buat ulang QR Code untuk {{ $table->table_number }}? QR lama tidak akan berlaku lagi."
                                                data-confirm-title="Reset QR Code Meja?"
                                                data-confirm-ok="Ya, Reset QR"
                                                data-confirm-variant="warning"
                                            >
                                                @csrf
                                                <button type="submit"
                                                        style="background:#c58a27;color:white;">
                                                    🔄 Reset QR
                                                </button>
                                            </form>

                                            <form
                                                action="{{ route('tables.destroy', $table->id) }}"
                                                method="POST"
                                                data-confirm="Meja {{ $table->table_number }} beserta QR Code-nya akan dihapus permanen."
                                                data-confirm-title="Hapus Meja?"
                                                data-confirm-ok="Ya, Hapus"
                                                data-confirm-variant="danger"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="delete-button">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="empty">
                                        Belum ada data meja.
                                        Silakan tambahkan meja terlebih dahulu.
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

<!-- MODAL EDIT MEJA -->
@foreach($tables as $table)

<div class="modal-overlay"
     id="editModal-{{ $table->id }}"
     onclick="closeOutside(event, 'editModal-{{ $table->id }}')">

    <div class="modal-content">

        <div class="modal-header">

            <h3>Edit Nomor Meja</h3>

            <button type="button"
                    class="close-button"
                    onclick="closeModal('editModal-{{ $table->id }}')">
                ×
            </button>

        </div>

        <form action="{{ route('tables.update', $table->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Nomor Meja</label>

                <input
                    type="text"
                    name="table_number"
                    value="{{ $table->table_number }}"
                    maxlength="20"
                    placeholder="Masukkan nomor meja"
                    required
                >

            </div>

            <p class="info" style="margin-bottom: 18px;">
                QR Code tetap menggunakan identitas yang sama.
                QR Code tidak perlu dicetak ulang jika hanya nomor meja yang diubah.
            </p>

            <div class="form-actions">

                <button type="submit" class="brown-button">
                    Simpan Perubahan
                </button>

                <button type="button"
                        class="cancel-button"
                        onclick="closeModal('editModal-{{ $table->id }}')">
                    Batal
                </button>

            </div>

        </form>

    </div>

</div>

@endforeach

<!-- JAVASCRIPT -->
<script>

    // BUKA MODAL EDIT
    function openEditModal(id) {
        document.getElementById('editModal-' + id)
            .classList.add('show');
    }

    // TUTUP MODAL
    function closeModal(id) {
        document.getElementById(id)
            .classList.remove('show');
    }

    // TUTUP MODAL KETIKA KLIK AREA LUAR
    function closeOutside(event, modalId) {
        if (event.target.id === modalId) {
            closeModal(modalId);
        }
    }

    // TUTUP MODAL DENGAN TOMBOL ESC
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            document.querySelectorAll('.modal-overlay.show')
                .forEach(modal => {
                    modal.classList.remove('show');
                });

        }

    });

    // CETAK QR CODE BERDASARKAN MEJA
    function printQR(id) {

        const row = document.getElementById('table-row-' + id);

        const tableNumber = row.querySelector(
            'td:nth-child(2) strong'
        ).textContent.trim();

        const qrImage = row.querySelector(
            '.qr-image img'
        ).src;

        const printWindow = window.open('', '_blank');

        if (!printWindow) {
            if (window.kkAlert) {
                window.kkAlert({
                    title: 'Pop-up Diblokir',
                    message: 'Izinkan pop-up browser terlebih dahulu untuk mencetak QR Code.',
                    okText: 'Mengerti',
                    variant: 'warning'
                });
            }
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <title>QR ${tableNumber}</title>

                <style>
                    body {
                        font-family: Arial, sans-serif;
                        text-align: center;
                        padding: 40px;
                        color: #4b3628;
                    }

                    .qr-card {
                        display: inline-block;
                        padding: 30px;
                        border: 1px solid #ddd;
                        border-radius: 12px;
                    }

                    img {
                        width: 240px;
                        height: 240px;
                    }

                    h2 {
                        margin-bottom: 10px;
                    }

                    p {
                        margin-top: 15px;
                    }

                    @media print {
                        body {
                            padding: 0;
                        }
                    }
                </style>
            </head>

            <body>
                <div class="qr-card">
                    <h2>KEDAI KARO</h2>
                    <h3>${tableNumber}</h3>
                    <img src="${qrImage}" alt="QR Code">
                    <p>Scan QR Code untuk memesan</p>
                </div>

                <script>
                    window.onload = function() {
                        window.print();
                    };
                <\/script>
            </body>
            </html>
        `);

        printWindow.document.close();
    }

</script>

</body>
</html>
