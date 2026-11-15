<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'storefront'])->name('storefront');
Route::post('/pesan', [OrderController::class, 'place'])->name('orders.place');
Route::get('/pesanan-saya', [OrderController::class, 'mine'])->name('orders.mine');
Route::get('/masuk', [AuthController::class, 'create'])->name('login');
Route::post('/masuk', [AuthController::class, 'store'])->name('login.store');
Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');

Route::prefix('penjual')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', ProductController::class)->except(['show']);
    Route::resource('pelanggan', PelangganController::class)->except(['show']);
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::post('/pesanan/{order}/bon', [OrderController::class, 'debt'])->name('orders.debt');
    Route::post('/bon/{order}/bayar', [OrderController::class, 'repay'])->name('orders.repay');
});
