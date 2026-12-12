
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ririn Mart | Sales Analytics</title>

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
            --light-green: #d1fae5;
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

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
            border-bottom: 1px solid #e8eee9;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 800;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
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

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            font-size: 14px;
            color: #52645b;
        }

        .nav-links a:hover {
            color: var(--green);
        }

        .nav-button {
            background: var(--green);
            color: white !important;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
        }

        .hero {
            padding: 85px 8% 75px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 65px;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(circle at 90% 15%, #d1fae5 0, transparent 28%),
                linear-gradient(135deg, #f7faf8, #ffffff);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #e4f5ec;
            color: var(--green);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .dot {
            width: 7px;
            height: 7px;
            background: var(--green);
            border-radius: 50%;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 66px);
            line-height: 1.12;
            letter-spacing: -2.5px;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: var(--green);
        }

        .hero p {
            color: var(--gray);
            font-size: 16px;
            line-height: 1.9;
            max-width: 510px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--green);
            color: white;
            padding: 16px 23px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 10px 25px #087f5b25;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            padding: 16px 23px;
            border: 1px solid #dce7df;
            background: white;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        .hero-note {
            margin-top: 25px;
            font-size: 12px;
            color: #819087;
        }

        .dashboard-preview {
            background: white;
            border: 1px solid #e5eee8;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 25px 70px #064e3b14;
            position: relative;
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .preview-header h3 {
            font-size: 16px;
        }

        .preview-header small {
            color: #84938a;
            font-size: 11px;
        }

        .preview-badge {
            background: #e7f7ef;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            padding: 8px 11px;
            border-radius: 8px;
        }

        .preview-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .stat-card {
            background: #f8faf9;
            border: 1px solid #edf2ee;
            border-radius: 15px;
            padding: 17px;
        }

        .stat-card small {
            display: block;
            color: #839087;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .stat-card strong {
            font-size: 24px;
            letter-spacing: -1px;
        }

        .stat-card span {
            display: block;
            color: var(--green);
            font-size: 11px;
            margin-top: 8px;
        }

        .chart-card {
            margin-top: 15px;
            padding: 18px;
            border: 1px solid #edf2ee;
            border-radius: 15px;
        }

        .chart-title {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .chart-title small {
            color: #9aa69e;
            font-weight: 400;
        }

        .chart {
            height: 105px;
            display: flex;
            align-items: end;
            gap: 12px;
            padding: 0 5px;
            border-bottom: 1px solid #e7eee9;
        }

        .bar {
            flex: 1;
            background: #b7e4ce;
            border-radius: 6px 6px 0 0;
            min-height: 15px;
        }

        .bar.active {
            background: var(--green);
        }

        .chart-labels {
            display: flex;
            justify-content: space-between;
            color: #9aa69e;
            font-size: 10px;
            margin-top: 10px;
        }

        .floating-tag {
            position: absolute;
            right: -18px;
            top: 48%;
            background: white;
            border: 1px solid #e5eee8;
            box-shadow: 0 12px 30px #064e3b12;
            padding: 14px 17px;
            border-radius: 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .floating-tag span {
            display: block;
            color: var(--green);
            font-size: 10px;
            margin-top: 5px;
        }

        .stats-section {
            padding: 40px 8%;
            background: white;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .big-stat {
            text-align: center;
            padding: 15px;
            border-right: 1px solid #edf2ee;
        }

        .big-stat:last-child {
            border-right: none;
        }

        .big-stat strong {
            font-size: 30px;
            color: var(--green);
            letter-spacing: -1px;
        }

        .big-stat p {
            font-size: 13px;
            color: var(--gray);
            margin-top: 8px;
        }

        .section {
            padding: 90px 8%;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 50px;
        }

        .section-heading small {
            color: var(--green);
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 1.5px;
        }

        .section-heading h2 {
            font-size: 38px;
            letter-spacing: -1.5px;
            margin: 15px 0;
        }

        .section-heading p {
            color: var(--gray);
            line-height: 1.8;
            font-size: 14px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            border: 1px solid #e7eee9;
            border-radius: 20px;
            padding: 30px;
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px #064e3b0d;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            background: #e4f5ec;
            color: var(--green);
            border-radius: 15px;
            font-size: 23px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 13px;
        }

        .feature-card p {
            font-size: 13px;
            color: var(--gray);
            line-height: 1.8;
        }

        .cta {
            margin: 0 8% 80px;
            padding: 55px;
            background: var(--dark-green);
            color: white;
            border-radius: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #c5e4d5;
            font-size: 14px;
            line-height: 1.8;
        }

        .cta .btn-primary {
            background: var(--gold);
            color: #26352c;
            box-shadow: none;
            white-space: nowrap;
        }

        footer {
            padding: 30px 8%;
            background: white;
            border-top: 1px solid #e7eee9;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            color: #829087;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 45px;
                padding-top: 60px;
            }

            .dashboard-preview {
                max-width: 600px;
                width: 100%;
                margin: auto;
            }

            .features {
                grid-template-columns: 1fr 1fr;
            }

            .floating-tag {
                right: 5px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .nav-links a:not(.nav-button) {
                display: none;
            }

            .hero {
                padding: 50px 5%;
            }

            .hero h1 {
                letter-spacing: -1.5px;
            }

            .dashboard-preview {
                padding: 17px;
            }

            .floating-tag {
                display: none;
            }

            .stats-section {
                padding: 25px 5%;
            }

            .stats-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .big-stat {
                border-right: none;
                border-bottom: 1px solid #edf2ee;
            }

            .section {
                padding: 65px 5%;
            }

            .section-heading h2 {
                font-size: 30px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .cta {
                margin: 0 5% 50px;
                padding: 35px 25px;
                flex-direction: column;
                align-items: start;
            }

            .cta h2 {
                font-size: 25px;
            }

            footer {
                padding: 25px 5%;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="/" class="brand">
            <div class="brand-icon">R</div>
            <div>Ririn <span>Mart.</span></div>
        </a>

        <div class="nav-links">
            <a href="#fitur">Fitur</a>
            <a href="#tentang">Tentang Sistem</a>
           
<a href="{{ route('login') }}" class="btn-primary">
    Masuk Sistem
</a>

        </div>
    </nav>

    <section class="hero">
        <div>
            <div class="eyebrow">
                <span class="dot"></span>
                RETAIL SALES ANALYTICS
            </div>

            <h1>
                Pahami Pola<br>
                Belanja dengan<br>
                <span>Lebih Cerdas.</span>
            </h1>

            <p>
                Sistem analisis transaksi penjualan Ririn Mart
                untuk menemukan keterkaitan produk, memahami
                pola pembelian, dan mendukung pengambilan
                keputusan berbasis data.
            </p>

            <div class="hero-buttons">
                <a href="/transactions" class="btn-primary">
                    Mulai Analisis <span>→</span>
                </a>

                <a href="#fitur" class="btn-secondary">
                    Jelajahi Fitur
                </a>
            </div>

            <div class="hero-note">
                Sistem analisis penjualan berbasis data transaksi.
            </div>
        </div>

        <div class="dashboard-preview">
            <div class="preview-header">
                <div>
                    <h3>Sales Overview</h3>
                    <small>Ringkasan dataset Ririn Mart</small>
                </div>

                <div class="preview-badge">
                    Dataset
                </div>
            </div>

            <div class="preview-stats">
                <div class="stat-card">
                    <small>Total Transaksi</small>
                    <strong>54.138</strong>
                    <span>Data transaksi</span>
                </div>

                <div class="stat-card">
                    <small>Produk Unik</small>
                    <strong>8.043</strong>
                    <span>Jenis produk</span>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-title">
                    <span>Aktivitas Dataset</span>
                    <small>Ilustrasi</small>
                </div>

                <div class="chart">
                    <div class="bar" style="height: 35%"></div>
                    <div class="bar" style="height: 55%"></div>
                    <div class="bar" style="height: 45%"></div>
                    <div class="bar" style="height: 70%"></div>
                    <div class="bar active" style="height: 90%"></div>
                    <div class="bar" style="height: 62%"></div>
                    <div class="bar" style="height: 78%"></div>
                </div>

                <div class="chart-labels">
                    <span>Data</span>
                    <span>Transaksi</span>
                    <span>Analisis</span>
                </div>
            </div>

            <div class="floating-tag">
                Association Rules
                <span>FP-Growth & Apriori</span>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="stats-row">
            <div class="big-stat">
                <strong>54.138</strong>
                <p>Transaksi Penjualan</p>
            </div>

            <div class="big-stat">
                <strong>8.043</strong>
                <p>Produk Unik</p>
            </div>

            <div class="big-stat">
                <strong>152K+</strong>
                <p>Detail Produk</p>
            </div>
        </div>
    </section>

    <section class="section" id="fitur">
        <div class="section-heading">
            <small>FITUR SISTEM</small>

            <h2>Analisis Penjualan<br>Dalam Satu Sistem</h2>

            <p>
                Mengelola data transaksi dan melakukan analisis
                pola keterkaitan produk secara terstruktur.
            </p>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">⇧</div>
                <h3>Import Dataset</h3>
                <p>
                    Mengunggah dataset transaksi penjualan
                    untuk diproses dan dianalisis dalam sistem.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⌘</div>
                <h3>FP-Growth</h3>
                <p>
                    Menemukan frequent itemset dan pola
                    keterkaitan produk berdasarkan transaksi.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⇄</div>
                <h3>Apriori</h3>
                <p>
                    Mengidentifikasi pola pembelian produk
                    menggunakan algoritma Apriori.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▥</div>
                <h3>Perbandingan Algoritma</h3>
                <p>
                    Membandingkan hasil FP-Growth dan Apriori
                    berdasarkan metrik pengujian penelitian.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⌁</div>
                <h3>Visualisasi Data</h3>
                <p>
                    Menampilkan ringkasan data dan hasil
                    analisis dalam bentuk visual.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▤</div>
                <h3>Laporan Analisis</h3>
                <p>
                    Menyajikan hasil pengujian algoritma
                    sebagai bahan evaluasi dan dokumentasi.
                </p>
            </div>
        </div>
    </section>

    <section class="cta" id="tentang">
        <div>
            <h2>Siap Memulai Analisis?</h2>
            <p>
                Kelola dataset dan temukan pola keterkaitan
                produk melalui Sistem Ririn Mart.
            </p>
        </div>

        <a href="/transactions" class="btn-primary">
            Masuk ke Sistem →
        </a>
    </section>

    <footer>
        <div>© 2026 Ririn Mart Sales Analytics</div>
        <div>FP-Growth · Apriori · Association Rules</div>
    </footer>

</body>
</html>
