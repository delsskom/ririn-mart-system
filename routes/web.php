<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\ComparisonController;

// ==========================================
// HALAMAN HOME
// ==========================================

Route::get('/', function () {
    return view('home');
})->name('home');

// ==========================================
// AUTENTIKASI ADMIN
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ==========================================
// DASHBOARD ADMIN
// ==========================================

Route::get('/dashboard', function () {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return view('dashboard');

})->name('dashboard');

// ==========================================
// DATA TRANSAKSI
// ==========================================

Route::get('/transactions', function () {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return app(TransactionController::class)->dataset();

})->name('transactions.dataset');

// UPLOAD DATASET

Route::post('/transactions/upload', function (Request $request) {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return app(TransactionController::class)->store($request);

})->name('transactions.upload');

// ==========================================
// PENGUJIAN ALGORITMA
// ==========================================

Route::get('/testing', function () {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return app(TestingController::class)->index();

})->name('testing.index');

Route::post('/testing/process', function (Request $request) {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return app(TestingController::class)->process($request);

})->name('testing.process');

// ==========================================
// HASIL ANALISIS
// ==========================================

Route::get('/analysis', function (Request $request) {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return app(AnalysisController::class)->index($request);

})->name('analysis.index');

// ==========================================
// PERBANDINGAN ALGORITMA
// ==========================================

Route::get('/comparison', function () {

    if (!session('admin_login')) {
        return redirect()->route('login');
    }

    return app(ComparisonController::class)->index();

})->name('comparison.index');
