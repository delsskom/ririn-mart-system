<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestingController extends Controller
{
    // Menampilkan halaman pengujian
    public function index()
    {
        return view('testing');
    }

    // Menerima konfigurasi pengujian
    public function process(Request $request)
    {
        $validated = $request->validate([
            'dataset' => 'required|string',
            'min_support' => 'required|numeric|gt:0|lte:1',
            'min_confidence' => 'required|numeric|gt:0|lte:1',
            'algorithm' => 'required|in:fp_growth,apriori',
        ]);

        // Simpan konfigurasi untuk tahap pemrosesan algoritma
        session([
            'testing_config' => $validated
        ]);

        return redirect()
            ->route('testing.index')
            ->with('info', 'Konfigurasi pengujian berhasil diterima. Algoritma siap dihubungkan dengan dataset transaksi.');
    }
}
