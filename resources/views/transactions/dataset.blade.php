
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Transaksi | Ririn Mart</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --green: #087f5b;
            --dark-green: #064e3b;
            --light-green: #e4f5ec;
            --dark: #172b25;
            --gray: #64748b;
            --background: #f7faf8;
            --border: #e7eee9;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            border-right: 1px solid var(--border);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 45px;
            padding-left: 8px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: var(--green);
            color: white;
            display: grid;
            place-items: center;
            border-radius: 13px;
        }

        .brand span {
            color: var(--green);
        }

        .menu-title {
            font-size: 11px;
            color: #9aa69e;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 15px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            padding: 14px 13px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--light-green);
            color: var(--green);
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #edf2ee;
            padding-top: 20px;
        }

        .logout {
            width: 100%;
            border: none;
            background: #fff1f1;
            color: #dc4444;
            padding: 14px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        /* MAIN */

        .main {
            margin-left: 260px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 27px;
            font-weight: 800;
        }

        .topbar p {
            color: var(--gray);
            font-size: 13px;
            margin-top: 8px;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .admin-icon {
            width: 38px;
            height: 38px;
            background: var(--light-green);
            color: var(--green);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .admin-info strong {
            display: block;
            font-size: 12px;
        }

        .admin-info small {
            color: var(--gray);
            font-size: 10px;
        }

        /* INTRO */

        .intro {
            margin-bottom: 22px;
        }

        .intro h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .intro p {
            color: var(--gray);
            font-size: 13px;
            line-height: 1.7;
        }

        /* ALERT */

        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.7;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* CONTENT CARD */

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .content-header {
            margin-bottom: 20px;
        }

        .content-header h3 {
            font-size: 16px;
            color: var(--dark);
        }

        .content-header p {
            font-size: 12px;
            color: var(--gray);
            margin-top: 7px;
            line-height: 1.7;
        }

        /* UPLOAD */

        .upload-area {
            background: #f5fbf7;
            border: 2px dashed #a8d8bd;
            border-radius: 14px;
            padding: 38px 20px;
            text-align: center;
        }

        .upload-icon {
            width: 60px;
            height: 60px;
            background: var(--light-green);
            color: var(--green);
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 27px;
            margin: 0 auto 15px;
        }

        .upload-area h3 {
            color: var(--dark-green);
            font-size: 16px;
            margin-bottom: 8px;
        }

        .upload-area p {
            color: var(--gray);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .file-input {
            display: none;
        }

        .file-label {
            display: inline-block;
            padding: 12px 24px;
            background: white;
            color: var(--green);
            border: 1px solid #a8d8bd;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .file-label:hover {
            background: var(--light-green);
        }

        .file-name {
            margin-top: 12px;
            font-size: 12px;
            color: var(--dark-green);
            font-weight: 600;
        }

        .upload-button {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 25px;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: .2s;
        }

        .upload-button:hover {
            background: var(--dark-green);
        }

        /* INFORMATION */

        .info-box {
            background: var(--light-green);
            border: 1px solid #d4ebdf;
            padding: 17px 20px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .info-box strong {
            color: var(--dark-green);
            font-size: 13px;
        }

        .info-box p {
            color: #52665c;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 7px;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            border: 1px solid #dce9e1;
            padding: 13px 14px;
            text-align: center;
            font-size: 12px;
        }

        th {
            background: var(--light-green);
            color: var(--dark-green);
            font-weight: 800;
        }

        td {
            background: white;
            color: var(--dark);
        }

        tbody tr:hover td {
            background: #f6fbf8;
        }

        .empty-data {
            padding: 25px;
            color: var(--gray);
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 25px;
            color: #94a39a;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media(max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .menu-title,
            .sidebar-bottom {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .topbar h1 {
                font-size: 22px;
            }

            .admin-info {
                display: none;
            }

            .content-card {
                padding: 18px 14px;
            }

            .upload-area {
                padding: 28px 12px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-icon">R</div>
            <div>Ririn <span>Mart.</span></div>
        </a>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">

            <a href="{{ route('dashboard') }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('transactions.dataset') }}" class="active">
                <span class="menu-icon">▤</span>
                Data Transaksi
            </a>

            <a href="{{ route('testing.index') }}">
                <span class="menu-icon">⌘</span>
                Pengujian
            </a>

            <a href="{{ route('analysis.index') }}">
                <span class="menu-icon">▥</span>
                Hasil Analisis
            </a>

            <a href="{{ route('comparison.index') }}">
                <span class="menu-icon">⇄</span>
                Perbandingan
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    ↪ Keluar dari Sistem
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main">

        <header class="topbar">

            <div>
                <h1>Data Transaksi</h1>
                <p>Kelola dataset transaksi penjualan Toko Ririn Mart.</p>
            </div>

            <div class="admin">
                <div class="admin-icon">A</div>
                <div class="admin-info">
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>
            </div>

        </header>

        <!-- INTRO -->

        <section class="intro">
            <h2>Pengelolaan Dataset Transaksi</h2>
            <p>
                Halaman ini digunakan untuk mengunggah dan mengelola
                dataset transaksi penjualan yang akan digunakan
                dalam proses analisis pola keterkaitan produk
                menggunakan algoritma FP-Growth dan Apriori.
            </p>
        </section>

        <!-- ALERT -->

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
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left: 20px; margin-top: 7px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- UPLOAD DATASET -->

        <section class="content-card">

            <div class="content-header">
                <h3>Upload Dataset Transaksi</h3>
                <p>
                    Unggah file dataset transaksi penjualan
                    untuk digunakan dalam proses pengujian algoritma.
                </p>
            </div>

            <form action="{{ route('transactions.upload') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="upload-area">

                    <div class="upload-icon">⇧</div>

                    <h3>Pilih Dataset Transaksi</h3>

                    <p>
                        Pilih file dataset dari perangkat kamu.
                        <br>
                        Format file yang didukung: CSV, XLSX, dan XLS.
                    </p>

                    <input
                        type="file"
                        name="dataset"
                        id="dataset"
                        class="file-input"
                        accept=".csv,.xlsx,.xls"
                        required
                    >

                    <label for="dataset" class="file-label">
                        Pilih File Dataset
                    </label>

                    <div class="file-name" id="file-name">
                        Belum ada file yang dipilih
                    </div>

                    <button type="submit" class="upload-button">
                        Upload Dataset
                    </button>

                </div>

            </form>

            <div class="info-box">
                <strong>Informasi Dataset</strong>
                <p>
                    Dataset yang diunggah akan menjadi sumber data
                    dalam pengujian algoritma FP-Growth dan Apriori.
                    Pastikan file yang dipilih sesuai dengan format
                    dan struktur data yang dibutuhkan sistem.
                </p>
            </div>

        </section>

        <!-- TABEL DATA TRANSAKSI -->

        <section class="content-card">

            <div class="content-header">
                <h3>Tabel Data Transaksi</h3>
                <p>
                    Data transaksi yang telah berhasil diunggah
                    akan ditampilkan pada bagian ini.
                </p>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(($transactions ?? []) as $index => $transaction)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ data_get($transaction, 'nama_produk', data_get($transaction, 'product_name', '-')) }}
                                </td>

                                <td>
                                    {{ data_get($transaction, 'jumlah', data_get($transaction, 'quantity', 0)) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty-data">
                                    Belum ada data transaksi yang ditampilkan.
                                    Silakan unggah dataset terlebih dahulu.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <footer>
            © 2026 Ririn Mart Sales Analytics
            <br><br>
            Transaction Dataset Management
        </footer>

    </main>

    <script>
        const fileInput = document.getElementById('dataset');
        const fileName = document.getElementById('file-name');

        fileInput.addEventListener('change', function () {
            if (this.files.length > 0) {
                fileName.textContent = this.files[0].name;
            } else {
                fileName.textContent = 'Belum ada file yang dipilih';
            }
        });
    </script>

</body>
</html>
