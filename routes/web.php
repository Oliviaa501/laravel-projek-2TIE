<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TokoController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Penjual\ProdukController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesananController;

// ---------- Halaman pembeli ----------

Route::get('/', [TokoController::class, 'beranda'])
        ->name('beranda');

// Keranjang
Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

Route::post('/keranjang/{id}', [KeranjangController::class, 'tambah'])
        ->name('keranjang.tambah');

Route::patch('/keranjang/{id}', [KeranjangController::class, 'ubah'])
        ->name('keranjang.ubah');

Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapus'])
        ->name('keranjang.hapus');

// Pesanan
Route::post('/pesanan', [PesananController::class, 'store'])
        ->name('pesanan.store');

Route::get('/pesanan', [PesananController::class, 'cek'])
        ->name('pesanan.cek');

Route::get('/pesanan/{kode}', [PesananController::class, 'show'])
        ->name('pesanan.show');

// ---------- Login penjual ----------

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'masuk'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'keluar'])
        ->middleware('auth')
        ->name('logout');

// ---------- Halaman penjual (harus login) ----------

Route::middleware('auth')->prefix('penjual')->name('penjual.')->group(function () {
    Route::redirect('/', '/penjual/pesanan');

    // Kelola produk: index, create, store, edit, update, destroy
    Route::resource('produk', ProdukController::class)->except('show');

    // Pesanan masuk
    Route::get('pesanan', [PenjualPesananController::class, 'index'])->name('pesanan.index');
    Route::patch('pesanan/{id}', [PenjualPesananController::class, 'update'])->name('pesanan.update');
    Route::delete('pesanan/{id}', [PenjualPesananController::class, 'destroy'])->name('pesanan.destroy');
});
