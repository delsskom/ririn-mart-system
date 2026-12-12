
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengujian Algoritma | Ririn Mart</title>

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
            --background: #f7faf8;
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
            left: 0;
            top: 0;
            background: white;
            border-right: 1px solid #e7eee9;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 10;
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

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #edf2ee;
            padding-top: 20px;
        }

        .logout {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: #fff1f1;
            color: #dc4444;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        /* MAIN */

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
        }

        .topbar p {
            font-size: 13px;
            color: var(--gray);
            margin-top: 8px;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 10px 15px;
            border: 1px solid #e7eee9;
            border-radius: 12px;
        }

        .admin-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--light-green);
            color: var(--green);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .admin strong {
            font-size: 12px;
        }

        .admin small {
            display: block;
            color: var(--gray);
            font-size: 10px;
            margin-top: 3px;
        }

        /* INTRO */

        .intro {
            margin-bottom: 25px;
        }

        .intro h2 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .intro p {
            font-size: 13px;
            line-height: 1.8;
            color: var(--gray);
        }

        /* FORM */

        .testing-card {
            background: white;
            border: 1px solid #e7eee9;
            border-radius: 18px;
            padding: 30px;
            max-width: 900px;
            box-shadow: 0 8px 25px rgba(6, 78, 59, .035);
        }

        .card-heading {
            margin-bottom: 27px;
        }

        .card-heading h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .card-heading p {
            font-size: 12px;
            color: var(--gray);
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 52px;
            border: 1px solid #dce5df;
            border-radius: 11px;
            padding: 0 15px;
            font-size: 13px;
            font-family: inherit;
            color: var(--dark);
            background: white;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px #087f5b12;
        }

        .form-group small {
            display: block;
            font-size: 11px;
            color: #94a39a;
            margin-top: 8px;
        }

        .parameter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        /* ALGORITHM */

        .algorithm-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .algorithm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .algorithm-option {
            position: relative;
        }

        .algorithm-option input {
            position: absolute;
            opacity: 0;
        }

        .algorithm-option label {
            min-height: 90px;
            border: 1.5px solid #dce5df;
            border-radius: 13px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 18px;
            cursor: pointer;
            transition: .2s;
        }

        .algorithm-option input:checked + label {
            border-color: var(--green);
            background: var(--light-green);
            box-shadow: 0 0 0 2px #087f5b12;
        }

        .algorithm-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: white;
            color: var(--green);
            font-size: 19px;
            font-weight: 800;
        }

        .algorithm-option strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .algorithm-option small {
            color: var(--gray);
            font-size: 10px;
        }

        /* BUTTON */

        .process-button {
            width: 100%;
            padding: 17px;
            border: none;
            border-radius: 12px;
            background: var(--green);
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
            font-family: inherit;
        }

        .process-button:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
        }

        .note {
            margin-top: 20px;
            padding: 15px;
            background: #f0f8f3;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.8;
            color: #47735d;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .alert.success {
            background: #e4f5ec;
            color: #087f5b;
        }

        .alert.error {
            background: #fff0f0;
            color: #c03939;
        }

        .validation {
            color: #dc4444;
            font-size: 11px;
            margin-top: 7px;
        }

        footer {
            text-align: center;
            color: #94a39a;
            font-size: 11px;
            padding: 35px 10px 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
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
                gap: 12px;
            }

            .admin {
                padding: 7px;
            }

            .admin > div:last-child {
                display: none;
            }

            .parameter-grid,
            .algorithm-grid {
                grid-template-columns: 1fr;
            }

            .testing-card {
                padding: 20px;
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
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('transactions.dataset') }}">
                <span>▤</span> Data Transaksi
            </a>

            <a href="{{ route('testing.index') }}" class="active">
                <span>⌘</span> Pengujian
            </a>

            <a href="#">
                <span>▥</span> Hasil Analisis
            </a>

            <a href="#">
                <span>⇄</span> Perbandingan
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
                <h1>Pengujian Algoritma</h1>
                <p>Pengaturan parameter analisis pola keterkaitan produk.</p>
            </div>

            <div class="admin">
                <div class="admin-icon">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>
            </div>
        </header>

        <section class="intro">
            <h2>Pengujian FP-Growth dan Apriori</h2>
            <p>
                Pilih dataset transaksi, tentukan nilai minimum support
                dan minimum confidence, kemudian pilih algoritma
                yang akan digunakan dalam proses pengujian.
            </p>
        </section>

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert success">
                {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                Terdapat kesalahan pada pengisian data.
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="testing-card">

            <div class="card-heading">
                <h3>Konfigurasi Pengujian</h3>
                <p>
                    Masukkan parameter pengujian sebelum menjalankan
                    algoritma.
                </p>
            </div>

            <form action="{{ route('testing.process') }}" method="POST">
                @csrf

                <!-- DATASET -->

                <div class="form-group">
                    <label for="dataset">Dataset Transaksi</label>

                    <select name="dataset" id="dataset" required>
                        <option value="transactions"
                            {{ old('dataset', 'transactions') == 'transactions' ? 'selected' : '' }}>
                            Dataset Transaksi
                        </option>
                    </select>

                    <small>
                        Dataset transaksi yang telah diimpor ke dalam sistem.
                    </small>
                </div>

                <!-- PARAMETER -->

                <div class="parameter-grid">

                    <div class="form-group">
                        <label for="min_support">Minimum Support</label>

                        <input
                            type="number"
                            name="min_support"
                            id="min_support"
                            min="0.0001"
                            max="1"
                            step="0.0001"
                            value="{{ old('min_support', '0.001') }}"
                            required
                        >

                        <small>
                            Nilai minimum frekuensi kemunculan itemset.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="min_confidence">Minimum Confidence</label>

                        <input
                            type="number"
                            name="min_confidence"
                            id="min_confidence"
                            min="0.0001"
                            max="1"
                            step="0.0001"
                            value="{{ old('min_confidence', '0.20') }}"
                            required
                        >

                        <small>
                            Nilai minimum tingkat kepercayaan aturan asosiasi.
                        </small>
                    </div>

                </div>

                <!-- PILIH ALGORITMA -->

                <div class="algorithm-title">
                    Pilih Algoritma
                </div>

                <div class="algorithm-grid">

                    <div class="algorithm-option">

                        <input
                            type="radio"
                            name="algorithm"
                            id="fp_growth"
                            value="fp_growth"
                            {{ old('algorithm', 'fp_growth') == 'fp_growth' ? 'checked' : '' }}
                            required
                        >

                        <label for="fp_growth">

                            <div class="algorithm-icon">FP</div>

                            <div>
                                <strong>FP-Growth</strong>
                                <small>Frequent Pattern Growth</small>
                            </div>

                        </label>

                    </div>

                    <div class="algorithm-option">

                        <input
                            type="radio"
                            name="algorithm"
                            id="apriori"
                            value="apriori"
                            {{ old('algorithm') == 'apriori' ? 'checked' : '' }}
                        >

                        <label for="apriori">

                            <div class="algorithm-icon">AP</div>

                            <div>
                                <strong>Apriori</strong>
                                <small>Frequent Itemset Generation</small>
                            </div>

                        </label>

                    </div>

                </div>

                <!-- BUTTON -->

                <button type="submit" class="process-button">
                    PROSES PENGUJIAN
                </button>

            </form>

            <div class="note">
                <strong>Informasi:</strong>
                Kedua algoritma menggunakan dataset dan parameter
                pengujian yang sama agar hasil perbandingan dapat
                dilakukan secara objektif.
            </div>

        </section>

        <footer>
            © 2026 Ririn Mart Sales Analytics
            <br><br>
            FP-Growth · Apriori · Association Rules
        </footer>

    </main>

</body>
</html>
