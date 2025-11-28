<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ProdukController::class, 'dashboard'])->name('dashboard');

    Route::resource('produk', ProdukController::class);
    Route::get('pesanan/katalog', [PesananController::class, 'katalog'])->name('pesanan.katalog');
    Route::get('pesanan/custom', [PesananController::class, 'custom'])->name('pesanan.custom');
    Route::post('pesanan/{id}/update-status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
});


