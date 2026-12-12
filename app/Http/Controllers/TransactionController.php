<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Menampilkan halaman Data Transaksi
    public function dataset()
    {
        return view('transactions.dataset');
    }
}
