<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perbandingan Algoritma | Ririn Mart</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        /* ALGORITHM CARDS */

        .algorithm-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 25px;
        }

        .algorithm-card {
            background: var(--light-green);
            border: 1px solid #d4ebdf;
            border-radius: 16px;
            padding: 22px;
        }

        .algorithm-card h3 {
            color: var(--dark-green);
            font-size: 16px;
            margin-bottom: 15px;
        }

        .algorithm-card .line {
            height: 2px;
            background: var(--green);
            margin-bottom: 15px;
        }

        .algorithm-card small {
            color: var(--gray);
            font-size: 11px;
        }

        .algorithm-card strong {
            display: block;
            color: var(--dark-green);
            font-size: 25px;
            margin-top: 8px;
        }

        /* CONTENT CARD */

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .content-header {
            margin-bottom: 18px;
        }

        .content-header h3 {
            font-size: 16px;
            color: var(--dark);
        }

        .content-header p {
            font-size: 11px;
            color: var(--gray);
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
            border: 1px solid #c7dfd2;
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

        /* CHART */

        .chart-container {
            position: relative;
            height: 330px;
            width: 100%;
        }

        .chart-empty {
            min-height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--gray);
            font-size: 13px;
            line-height: 1.8;
            background: #f8faf9;
            border-radius: 12px;
            padding: 25px;
        }

        .chart-empty strong {
            color: var(--dark-green);
        }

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

            .algorithm-cards {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 18px 14px;
            }

            .chart-container {
                height: 260px;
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

            <a href="{{ route('analysis.index') }}">
                <span class="menu-icon">▥</span>
                Hasil Analisis
            </a>

            <a href="{{ route('comparison.index') }}" class="active">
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
                <h1>Perbandingan Algoritma</h1>
                <p>Perbandingan hasil pengujian FP-Growth dan Apriori pada Ririn Mart.</p>
            </div>

            <div class="admin">
                <div class="admin-icon">A</div>
                <div class="admin-info">
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>
            </div>

        </header>

        <section class="intro">
            <h2>Hasil Perbandingan Algoritma</h2>
            <p>
                Halaman ini menyajikan perbandingan kinerja algoritma
                FP-Growth dan Apriori berdasarkan hasil pengujian
                menggunakan dataset dan parameter yang sama.
            </p>
        </section>

        <!-- RINGKASAN ALGORITMA -->

        <section class="algorithm-cards">

            <div class="algorithm-card">

                <h3>FP-Growth</h3>

                <div class="line"></div>

                <small>Jumlah Frequent Itemset</small>

                <strong>
                    {{ $fpGrowth['jumlah_itemset'] ?? '-' }}
                </strong>

            </div>

            <div class="algorithm-card">

                <h3>Apriori</h3>

                <div class="line"></div>

                <small>Jumlah Frequent Itemset</small>

                <strong>
                    {{ $apriori['jumlah_itemset'] ?? '-' }}
                </strong>

            </div>

        </section>

        <!-- TABEL PERBANDINGAN -->

        <section class="content-card">

            <div class="content-header">
                <h3>Tabel Perbandingan</h3>
                <p>
                    Perbandingan hasil pengujian berdasarkan masing-masing aspek.
                </p>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Aspek</th>
                            <th>FP-Growth</th>
                            <th>Apriori</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td><strong>Support</strong></td>
                            <td>{{ $fpGrowth['support'] ?? '-' }}</td>
                            <td>{{ $apriori['support'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Confidence</strong></td>
                            <td>{{ $fpGrowth['confidence'] ?? '-' }}</td>
                            <td>{{ $apriori['confidence'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Lift</strong></td>
                            <td>{{ $fpGrowth['lift'] ?? '-' }}</td>
                            <td>{{ $apriori['lift'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Waktu Pemrosesan</strong></td>
                            <td>{{ $fpGrowth['waktu'] ?? '-' }}</td>
                            <td>{{ $apriori['waktu'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Accuracy</strong></td>
                            <td>{{ $fpGrowth['accuracy'] ?? '-' }}</td>
                            <td>{{ $apriori['accuracy'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Precision</strong></td>
                            <td>{{ $fpGrowth['precision'] ?? '-' }}</td>
                            <td>{{ $apriori['precision'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Recall</strong></td>
                            <td>{{ $fpGrowth['recall'] ?? '-' }}</td>
                            <td>{{ $apriori['recall'] ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td><strong>F1-Score</strong></td>
                            <td>{{ $fpGrowth['f1_score'] ?? '-' }}</td>
                            <td>{{ $apriori['f1_score'] ?? '-' }}</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- GRAFIK PERBANDINGAN -->

        <section class="content-card">

            <div class="content-header">
                <h3>Grafik Perbandingan Kinerja Algoritma</h3>
                <p>
                    Visualisasi perbandingan jumlah frequent itemset kedua algoritma.
                </p>
            </div>

            @if(
                is_numeric($fpGrowth['jumlah_itemset'] ?? null) &&
                is_numeric($apriori['jumlah_itemset'] ?? null)
            )

                <div class="chart-container">
                    <canvas id="comparisonChart"></canvas>
                </div>

            @else

                <div class="chart-empty">
                    <div>
                        <strong>Grafik Belum Tersedia</strong>
                        <br>
                        Grafik perbandingan akan ditampilkan setelah
                        hasil pengujian kedua algoritma tersedia.
                    </div>
                </div>

            @endif

        </section>

        <footer>
            © 2026 Ririn Mart Sales Analytics
            <br><br>
            FP-Growth · Apriori · Algorithm Comparison
        </footer>

    </main>

    @if(
        is_numeric($fpGrowth['jumlah_itemset'] ?? null) &&
        is_numeric($apriori['jumlah_itemset'] ?? null)
    )

        <script>
            const ctx = document.getElementById('comparisonChart');

            new Chart(ctx, {
                type: 'bar',

                data: {
                    labels: ['Jumlah Frequent Itemset'],

                    datasets: [
                        {
                            label: 'FP-Growth',
                            data: [{{ $fpGrowth['jumlah_itemset'] }}],
                            backgroundColor: '#087f5b',
                            borderRadius: 8
                        },
                        {
                            label: 'Apriori',
                            data: [{{ $apriori['jumlah_itemset'] }}],
                            backgroundColor: '#9acdb5',
                            borderRadius: 8
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Frequent Itemset'
                            }
                        }
                    }
                }
            });
        </script>

    @endif

</body>
</html>