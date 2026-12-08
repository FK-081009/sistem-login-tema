<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'tema:rumah_sakit'])->group(function () {
    Route::get('/rumah-sakit', function () {
        return view('dashboard', [
            'judul' => 'Dashboard Rumah Sakit',
            'warna' => 'bg-blue-600',
            'menu'  => ['Data Pasien', 'Jadwal Dokter', 'Rekam Medis', 'Apotek'],
        ]);
    });
});

Route::middleware(['auth', 'tema:rumah_makan'])->group(function () {
    Route::get('/rumah-makan', function () {
        return view('dashboard', [
            'judul' => 'Dashboard Rumah Makan',
            'warna' => 'bg-orange-600',
            'menu'  => ['Daftar Menu', 'Pesanan Meja', 'Kasir & Pembayaran', 'Stok Bahan'],
        ]);
    });
});

Route::middleware(['auth', 'tema:toko'])->group(function () {
    Route::get('/toko', function () {
        return view('dashboard', [
            'judul' => 'Dashboard Toko',
            'warna' => 'bg-emerald-600',
            'menu'  => ['Daftar Produk', 'Transaksi Kasir', 'Stok Barang', 'Laporan Penjualan'],
        ]);
    });
});