
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Analisis | Ririn Mart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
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

        /* =========================
           SIDEBAR
        ========================= */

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
            transition: .2s;
        }

        .logout:hover {
            background: #ffe1e1;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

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

        /* =========================
           AREA HASIL ANALISIS
        ========================= */

        .analysis-card {
            background: #ffffff;
            border: 1px solid var(--border);
            padding: 35px;
            border-radius: 16px;
            max-width: 1100px;
            min-height: 480px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.025);
        }

        .analysis-title {
            color: var(--dark-green);
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        /* =========================
           PILIHAN ALGORITMA
        ========================= */

        .algorithm-box {
            background: var(--light-green);
            padding: 22px;
            border-radius: 18px;
            min-height: 175px;
            margin-bottom: 28px;
            border: 1px solid #d4ebdf;
        }

        .algorithm-box p {
            color: var(--dark-green);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .algorithm-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .algorithm-button {
            background: var(--green);
            color: white;
            border: 2px solid var(--green);
            padding: 20px 15px;
            border-radius: 13px;
            text-align: center;
            font-size: 14px;
            font-weight: 800;
            transition: .2s;
        }

        .algorithm-button:hover {
            background: var(--dark-green);
            border-color: var(--dark-green);
            transform: translateY(-2px);
        }

        .algorithm-button.active {
            background: white;
            color: var(--green);
            border-color: white;
            box-shadow: 0 3px 10px rgba(8, 127, 91, 0.10);
        }

        /* =========================
           TABEL ATURAN ASOSIASI
        ========================= */

        .table-title {
            color: var(--dark-green);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
            color: var(--dark-green);
        }

        th, td {
            border: 1px solid #b8dcca;
            padding: 14px 12px;
            text-align: center;
            font-size: 12px;
        }

        th {
            background: #e4f5ec;
            font-weight: 800;
        }

        td {
            background: #ffffff;
            font-weight: 600;
        }

        tbody tr:hover td {
            background: #f3faf6;
        }

        /* =========================
           KONDISI KOSONG
        ========================= */

        .empty {
            padding: 35px 15px;
            color: var(--dark-green);
            line-height: 1.8;
            text-align: center;
        }

        .empty-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            display: grid;
            place-items: center;
            background: var(--light-green);
            color: var(--green);
            border-radius: 14px;
            font-size: 24px;
        }

        .empty strong {
            font-size: 14px;
        }

        .empty p {
            font-size: 12px;
            color: var(--gray);
            margin-top: 7px;
        }

        .empty a {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 19px;
            background: var(--green);
            color: white;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .empty a:hover {
            background: var(--dark-green);
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            text-align: center;
            padding: 25px;
            color: #94a39a;
            font-size: 11px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }

            .analysis-card {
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

            .admin-info {
                display: none;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 22px;
            }

            .analysis-card {
                padding: 20px 15px;
            }

            .analysis-title {
                font-size: 17px;
                line-height: 1.5;
            }

            .algorithm-options {
                grid-template-columns: 1fr;
            }

            .algorithm-box {
                padding: 17px;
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

            <a href="{{ route('transactions.dataset') }}">
                <span class="menu-icon">▤</span>
                Data Transaksi
            </a>

            <a href="{{ route('testing.index') }}">
                <span class="menu-icon">⌘</span>
                Pengujian
            </a>

            <a href="{{ route('analysis.index') }}" class="active">
                <span class="menu-icon">▥</span>
                Hasil Analisis
            </a>

            <a href="#">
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

        <!-- HEADER -->

        <header class="topbar">

            <div>
                <h1>Hasil Analisis</h1>

                <p>
                    Informasi hasil pencarian pola keterkaitan produk Ririn Mart.
                </p>
            </div>

            <div class="admin">

                <div class="admin-icon">A</div>

                <div class="admin-info">
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>

            </div>

        </header>

        <!-- AREA ANALISIS -->

        <section class="analysis-card">

            <h2 class="analysis-title">
                HASIL ANALISIS POLA KETERKAITAN PRODUK
            </h2>

            <!-- PILIH ALGORITMA -->

            <div class="algorithm-box">

                <p>
                    Pilih algoritma untuk melihat hasil pola pembelian produk
                </p>

                <div class="algorithm-options">

                    <a href="{{ route('analysis.index', ['algorithm' => 'fp_growth']) }}"
                       class="algorithm-button {{ ($selectedAlgorithm ?? 'fp_growth') == 'fp_growth' ? 'active' : '' }}">

                        FP-Growth

                    </a>

                    <a href="{{ route('analysis.index', ['algorithm' => 'apriori']) }}"
                       class="algorithm-button {{ ($selectedAlgorithm ?? 'fp_growth') == 'apriori' ? 'active' : '' }}">

                        Apriori

                    </a>

                </div>

            </div>

            <!-- TABEL ATURAN ASOSIASI -->

            <h3 class="table-title">
                Tabel Aturan Asosiasi
            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th style="width: 15%;">No.</th>
                            <th>Produk yang dibeli</th>
                            <th>Produk terkait</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($rules ?? [] as $index => $rule)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ is_array($rule['antecedents'] ?? null)
                                        ? implode(', ', $rule['antecedents'])
                                        : ($rule['antecedents'] ?? '-') }}
                                </td>

                                <td>
                                    {{ is_array($rule['consequents'] ?? null)
                                        ? implode(', ', $rule['consequents'])
                                        : ($rule['consequents'] ?? '-') }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3">

                                    <div class="empty">

                                        <div class="empty-icon">⌕</div>

                                        <strong>
                                            Belum Ada Hasil Analisis
                                        </strong>

                                        <p>
                                            Belum terdapat aturan asosiasi untuk algoritma
                                            {{ ($selectedAlgorithm ?? 'fp_growth') == 'fp_growth'
                                                ? 'FP-Growth'
                                                : 'Apriori' }}.
                                            Silakan lakukan pengujian algoritma terlebih dahulu.
                                        </p>

                                        <a href="{{ route('testing.index') }}">
                                            Mulai Pengujian
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- FOOTER -->

        <footer>
            © 2026 Ririn Mart Sales Analytics
            <br><br>
            FP-Growth · Apriori · Association Rules
        </footer>

    </main>

</body>
</html>
