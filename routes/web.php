<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IkanController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;

// ─── PUBLIC ───────────────────────────────────────────────────
Route::get('/',         [HomeController::class, 'index'])->name('home');
Route::get('/tentang',  [HomeController::class, 'about'])->name('about');

// ─── AUTH ─────────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── ADMIN ────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth.manual', 'is.admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk (ganti ikan)
    Route::resource('produk', ProdukController::class)->except(['show']);

    // Kategori
    Route::resource('kategori', KategoriController::class)->except(['show']);

    // Transaksi
    Route::get('/transaksi',                    [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create',             [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi',                   [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}',        [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::delete('/transaksi/{transaksi}',     [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});