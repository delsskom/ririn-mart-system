
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - Ririn Mart</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e8fbf2;
            margin: 0;
            padding: 35px 20px;
            color: #334155;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .header {
            background: white;
            padding: 28px 32px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .header h1 {
            color: #166534;
            margin: 0 0 8px;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            color: #64748b;
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .content {
            background: white;
            margin-top: 25px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .content h2 {
            color: #166534;
            margin-top: 0;
        }

        .description {
            color: #64748b;
            line-height: 1.7;
        }

        .upload-box {
            margin-top: 25px;
            padding: 40px 20px;
            text-align: center;
            border: 2px dashed #86cba5;
            background: #f3fcf6;
            border-radius: 14px;
        }

        .upload-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .upload-box h3 {
            color: #166534;
            margin-bottom: 10px;
        }

        .upload-box p {
            color: #64748b;
        }

        input[type="file"] {
            display: block;
            max-width: 100%;
            margin: 25px auto;
            padding: 12px;
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #166534;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 9px;
            margin-top: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .info {
            margin-top: 25px;
            padding: 18px;
            background: #f8fafc;
            border-radius: 10px;
            line-height: 1.7;
        }

        .info strong {
            color: #166534;
        }

        @media(max-width: 600px) {
            body {
                padding: 18px 12px;
            }

            .header, .content {
                padding: 22px;
            }

            .header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Ririn Mart</h1>
            <p>Sistem Analisis Pola Keterkaitan Produk</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" style="background:#dc2626">
                Logout
            </button>
        </form>
    </div>

    <div class="content">

        <h2>Data Transaksi</h2>

        <p class="description">
            Halaman ini digunakan untuk mengelola dan mengimpor
            dataset transaksi penjualan Ririn Mart sebagai data
            yang akan digunakan dalam proses analisis pola
            keterkaitan produk menggunakan algoritma FP-Growth
            dan Apriori.
        </p>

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
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="upload-box">

            <div class="upload-icon">📂</div>

            <h3>Upload Dataset Transaksi</h3>

            <p>
                Pilih dataset transaksi penjualan untuk diunggah
                ke dalam sistem.
            </p>

            <form action="{{ route('transactions.upload') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <input
                    type="file"
                    name="dataset"
                    accept=".csv,.xlsx,.xls"
                    required
                >

                <button type="submit">
                    Upload Dataset
                </button>

            </form>

            <p>
                Format file yang didukung: CSV, XLSX, dan XLS.
            </p>

        </div>

        <div class="info">
            <strong>Informasi Dataset</strong>
            <p>
                Dataset yang diunggah akan menjadi sumber data
                untuk pengujian dan perbandingan algoritma
                FP-Growth dan Apriori.
            </p>
        </div>

    </div>

</div>

</body>
</html>
