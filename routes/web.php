<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pelangganController;
use App\Http\Controllers\penjualanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\produkController;
use App\Http\Controllers\detailpenjualanController;
use App\Http\Controllers\AuthController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::get('/dasboard', function () {
    return view('dasboard');
});

Route::get('/pelanggan', [pelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/create', [pelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan', [pelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{id}', [pelangganController::class, 'show'])->name('pelanggan.show');
Route::get('/pelanggan/{id}/edit', [pelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/{id}', [pelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('/pelanggan/{id}', [pelangganController::class, 'destroy'])->name('pelanggan.destroy');

Route::get('/penjualan', [penjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [penjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [penjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{id}', [penjualanController::class, 'show'])->name('penjualan.show');
Route::get('/penjualan/{id}/edit', [penjualanController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/{id}', [penjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{id}', [penjualanController::class, 'destroy'])->name('penjualan.destroy');

Route::get('/produk', [produkController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [produkController::class, 'create'])->name('produk.create');
Route::post('/produk', [produkController::class, 'store'])->name('produk.store');
Route::get('/produk/{id}', [produkController::class, 'show'])->name('produk.show');
Route::get('/produk/{id}/edit', [produkController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}', [produkController::class, 'update'])->name('produk.update');
Route::delete('/produk/{id}', [produkController::class, 'destroy'])->name('produk.destroy');

Route::get('/detailpenjualan', [detailpenjualanController::class, 'index'])->name('detailpenjualan.index');
Route::get('/detailpenjualan/create', [detailpenjualanController::class, 'create'])->name('detailpenjualan.create');
Route::post('/detailpenjualan', [detailpenjualanController::class, 'store'])->name('detailpenjualan.store');
Route::get('/detailpenjualan/{id}/struk', [detailpenjualanController::class, 'struk'])->name('detailpenjualan.struk');
Route::put('/detailpenjualan/{id}', [detailpenjualanController::class, 'update'])->name('detailpenjualan.update');
Route::delete('/detailpenjualan/{id}', [detailpenjualanController::class, 'destroy'])->name('detailpenjualan.destroy');

// Auth / Login routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest'); // Halaman login
Route::post('login', [AuthController::class, 'login']); // Proses login
Route::get('logout', [AuthController::class, 'logout'])->name('logout'); // Proses logout

