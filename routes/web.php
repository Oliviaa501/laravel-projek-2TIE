<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesananController;
use App\Http\Controllers\Penjual\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\TokoController;
use Illuminate\Support\Facades\Route;

// ---------- Pembeli ----------
Route::get('/', [TokoController::class, 'beranda'])->name('beranda');

Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/{produk}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::get('/pesanan', [PesananController::class, 'cek'])->name('pesanan.cek');
Route::get('/pesanan/{pesanan:kode}', [PesananController::class, 'show'])->name('pesanan.show');

// ---------- Login penjual ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'masuk'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'keluar'])
    ->middleware('auth')
    ->name('logout');

// ---------- Penjual ----------
Route::middleware('auth')->prefix('penjual')->name('penjual.')->group(function () {
    Route::redirect('/', '/penjual/pesanan');

    Route::resource('produk', ProdukController::class)->except('show');

    Route::get('pesanan', [PenjualPesananController::class, 'index'])->name('pesanan.index');
    Route::patch('pesanan/{pesanan}', [PenjualPesananController::class, 'update'])->name('pesanan.update');
    Route::delete('pesanan/{pesanan}', [PenjualPesananController::class, 'destroy'])->name('pesanan.destroy');
});