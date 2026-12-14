
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Ririn Mart</title>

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
            --gold: #f5b942;
            --dark: #172b25;
            --gray: #64748b;
            --light: #f7faf8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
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
            border-right: 1px solid #e7eee9;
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
            font-size: 23px;
        }

        .brand span {
            color: var(--green);
        }

        .menu-title {
            font-size: 11px;
            color: #9aa69e;
            font-weight: 700;
            letter-spacing: 1.2px;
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
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 13px;
            transition: 0.2s;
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

        /* MAIN CONTENT */

        .main {
            margin-left: 260px;
            padding: 35px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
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
            border: 1px solid #e7eee9;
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

        /* WELCOME */

        .welcome {
            background: linear-gradient(110deg, #064e3b, #087f5b);
            padding: 30px;
            border-radius: 18px;
            color: white;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d1fae5;
            font-size: 13px;
            line-height: 1.8;
            max-width: 600px;
        }

        .welcome-label {
            display: inline-block;
            margin-top: 17px;
            background: #ffffff20;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
        }

        /* STATISTICS */

        .section-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e7eee9;
            padding: 23px;
            border-radius: 16px;
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px #064e3b0d;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--light-green);
            color: var(--green);
            border-radius: 12px;
            font-size: 20px;
        }

        .stat-card small {
            color: var(--gray);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-card h2 {
            font-size: 27px;
            letter-spacing: -1px;
            margin-bottom: 7px;
        }

        .stat-card p {
            color: #94a39a;
            font-size: 11px;
        }

        /* CHART */

        .chart-card {
            background: white;
            border: 1px solid #e7eee9;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .chart-header h3 {
            font-size: 16px;
        }

        .chart-header p {
            color: var(--gray);
            font-size: 11px;
            margin-top: 6px;
        }

        .chart-badge {
            background: var(--light-green);
            color: var(--green);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
        }

        .chart {
            height: 230px;
            display: flex;
            align-items: end;
            justify-content: space-around;
            gap: 20px;
            border-bottom: 1px solid #e7eee9;
            padding: 15px 15px 0;
        }

        .bar-group {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: end;
            align-items: center;
            gap: 10px;
        }

        .bar {
            width: 55%;
            max-width: 55px;
            background: #b7e4ce;
            border-radius: 7px 7px 0 0;
        }

        .bar.active {
            background: var(--green);
        }

        .bar-label {
            font-size: 11px;
            color: var(--gray);
            margin-bottom: -22px;
            position: relative;
            top: 27px;
        }

        /* QUICK MENU */

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .quick-card {
            display: block;
            background: white;
            border: 1px solid #e7eee9;
            padding: 20px;
            border-radius: 14px;
            transition: 0.2s;
        }

        .quick-card:hover {
            border-color: var(--green);
            transform: translateY(-3px);
        }

        .quick-card strong {
            display: block;
            font-size: 13px;
            margin: 12px 0 7px;
        }

        .quick-card p {
            color: var(--gray);
            font-size: 11px;
            line-height: 1.7;
        }

        .quick-icon {
            font-size: 23px;
            color: var(--green);
        }

        footer {
            text-align: center;
            padding: 20px;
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

            .stats {
                grid-template-columns: 1fr 1fr;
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

            .topbar {
                align-items: flex-start;
                gap: 15px;
            }

            .topbar h1 {
                font-size: 22px;
            }

            .admin {
                padding: 7px;
            }

            .admin-info {
                display: none;
            }

            .stats,
            .quick-menu {
                grid-template-columns: 1fr;
            }

            .chart {
                gap: 8px;
                height: 190px;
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

            <a href="{{ route('dashboard') }}" class="active">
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

        <!-- TOPBAR -->

        <header class="topbar">

            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan sistem analisis pola keterkaitan produk Ririn Mart.</p>
            </div>

            <div class="admin">

                <div class="admin-icon">A</div>

                <div class="admin-info">
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>

            </div>

        </header>

        <!-- WELCOME -->

        <section class="welcome">

            <h2>Selamat Datang di Ririn Mart!</h2>

            <p>
                Sistem Analisis Pola Keterkaitan Produk menggunakan
                algoritma FP-Growth dan Apriori untuk menemukan
                hubungan antarproduk berdasarkan transaksi penjualan.
            </p>

            <div class="welcome-label">
                RETAIL SALES ANALYTICS
            </div>

        </section>

        <!-- STATISTICS -->

        <h3 class="section-title">Ringkasan Data</h3>

        <section class="stats">

            <div class="stat-card">

                <div class="stat-top">
                    <small>Total Transaksi</small>
                    <div class="stat-icon">▤</div>
                </div>

                <h2>54.138</h2>

                <p>Jumlah transaksi penjualan</p>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <small>Total Produk</small>
                    <div class="stat-icon">▣</div>
                </div>

                <h2>8.043</h2>

                <p>Produk unik dalam dataset</p>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <small>Dataset</small>
                    <div class="stat-icon">▥</div>
                </div>

                <h2>152.340</h2>

                <p>Detail produk transaksi</p>

            </div>

        </section>

        <!-- CHART -->

        <h3 class="section-title">Grafik Transaksi Penjualan</h3>

        <section class="chart-card">

            <div class="chart-header">

                <div>
                    <h3>Aktivitas Transaksi</h3>
                    <p>Visualisasi ilustratif aktivitas data penjualan.</p>
                </div>

                <div class="chart-badge">
                    Dataset Ririn Mart
                </div>

            </div>

            <div class="chart">

                <div class="bar-group">
                    <div class="bar" style="height: 55%"></div>
                    <span class="bar-label">Agustus</span>
                </div>

                <div class="bar-group">
                    <div class="bar active" style="height: 65%"></div>
                    <span class="bar-label">September</span>
                </div>

                <div class="bar-group">
                    <div class="bar" style="height: 80%"></div>
                    <span class="bar-label">Oktober</span>
                </div>

            </div>

        </section>

        <!-- QUICK MENU -->

        <h3 class="section-title">Menu Sistem</h3>

        <section class="quick-menu">

            <a href="{{ route('transactions.dataset') }}" class="quick-card">
                <div class="quick-icon">⇧</div>
                <strong>Data Transaksi</strong>
                <p>Kelola dan unggah dataset transaksi penjualan.</p>
            </a>

            <a href="{{ route('testing.index') }}" class="quick-card">
                <div class="quick-icon">⌘</div>
                <strong>Pengujian Algoritma</strong>
                <p>Lakukan pengujian FP-Growth dan Apriori.</p>
            </a>

            <a href="{{ route('comparison.index') }}" class="quick-card">
                <div class="quick-icon">⇄</div>
                <strong>Hasil Perbandingan</strong>
                <p>Lihat perbandingan hasil kedua algoritma.</p>
            </a>

        </section>

        <footer>
            © 2026 Ririn Mart Sales Analytics
            <br><br>
            FP-Growth · Apriori · Association Rules
        </footer>

    </main>

</body>
</html>
