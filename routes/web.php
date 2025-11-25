<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DirectCheckoutController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Routes
Route::get('/', [ProdukController::class, 'index'])->name('home');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/kategori/{kategori}', [ProdukController::class, 'byKategori'])->name('produk.kategori');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

// Checkout Routes - DIPISAH SEPENUHNYA
Route::post('/checkout/cart', [PaymentController::class, 'checkoutFromCart'])->name('checkout.cart');
Route::post('/checkout/direct', [DirectCheckoutController::class, 'processDirectCheckout'])->name('checkout.direct');

// Pembayaran Routes
Route::get('/pembayaran', [PaymentController::class, 'index'])->name('form.pembayaran');
Route::post('/pembayaran/simpan', [PaymentController::class, 'simpan'])->name('simpan.pembayaran');
Route::get('/pembayaran/riwayat', [PaymentController::class, 'riwayat'])->name('riwayat.pembayaran');
Route::post('/pembayaran/ubah-status/{id}', [PaymentController::class, 'ubahStatus'])->name('pembayaran.ubahStatus');

// Keranjang Routes
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::get('/keranjang/{id}', [KeranjangController::class, 'show'])->name('keranjang.show');
Route::get('/keranjang/{id}/edit', [KeranjangController::class, 'edit'])->name('keranjang.edit');
Route::post('/keranjang/{produk_id}', [KeranjangController::class, 'store'])->name('keranjang.store');
Route::put('/keranjang/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
Route::delete('/keranjang/clear', [KeranjangController::class, 'clear'])->name('keranjang.clear');

// Ulasan Routes
// Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
// Route::get('/ulasan/create/{produk_id}', [UlasanController::class, 'create'])->name('ulasan.create');
// Route::get('/ulasan/produk/{produk_id}', [UlasanController::class, 'produkUlasan'])->name('ulasan.produk');
// Route::post('/ulasan/{produk_id}', [UlasanController::class, 'store'])->name('ulasan.store');
// Route::get('/ulasan/{id}/edit', [UlasanController::class, 'edit'])->name('ulasan.edit');
// Route::put('/ulasan/{id}', [UlasanController::class, 'update'])->name('ulasan.update');
// Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

// Ulasan routes
// ULASAN
Route::get('/ulasan/create/{pembayaran_id}', [UlasanController::class, 'create'])->name('ulasan.create');
Route::post('/ulasan/store', [UlasanController::class, 'store'])->name('ulasan.store');
Route::get('/ulasan/saya', [UlasanController::class, 'myReviews'])->name('ulasan.my-reviews');
Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');
Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
Route::get('/ulasan/create/{produk_id}', [UlasanController::class, 'create'])->name('ulasan.create');
Route::get('/ulasan/produk/{produk_id}', [UlasanController::class, 'produkUlasan'])->name('ulasan.produk');
Route::post('/ulasan/{produk_id}', [UlasanController::class, 'store'])->name('ulasan.store');
Route::get('/ulasan/{id}/edit', [UlasanController::class, 'edit'])->name('ulasan.edit');
Route::put('/ulasan/{id}', [UlasanController::class, 'update'])->name('ulasan.update');
Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');



// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\PaymentController;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\KeranjangController;
// use App\Http\Controllers\UlasanController;
// use App\Http\Controllers\ProdukController;

// // Auth Routes
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// // Public Routes - Bisa diakses tanpa login
// Route::get('/', [ProdukController::class, 'index'])->name('home');
// Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
// Route::get('/produk/kategori/{kategori}', [ProdukController::class, 'byKategori'])->name('produk.kategori');
// Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
// Route::get('/ulasan/produk/{produk_id}', [UlasanController::class, 'produkUlasan'])->name('ulasan.produk');

// // Protected Routes - TANPA MIDDLEWARE GROUP (Auth check di controller)
// Route::get('/pembayaran', [PaymentController::class, 'index'])->name('form.pembayaran');
// Route::post('/pembayaran/simpan', [PaymentController::class, 'simpan'])->name('simpan.pembayaran');
// Route::get('/pembayaran/hapus', [PaymentController::class, 'hapus'])->name('hapus.pembayaran');
// Route::get('/pembayaran/riwayat', [PaymentController::class, 'riwayat'])->name('riwayat.pembayaran');
// Route::post('/pembayaran/ubah-status/{id}', [PaymentController::class, 'ubahStatus'])->name('pembayaran.ubahStatus');

// // CRUD 2: Ulasan (FULL CRUD)
// Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
// Route::get('/ulasan/create/{produk_id}', [UlasanController::class, 'create'])->name('ulasan.create');
// Route::get('/ulasan/{id}', [UlasanController::class, 'show'])->name('ulasan.show');
// Route::get('/ulasan/{id}/edit', [UlasanController::class, 'edit'])->name('ulasan.edit');
// Route::post('/ulasan/{produk_id}', [UlasanController::class, 'store'])->name('ulasan.store');
// Route::put('/ulasan/{id}', [UlasanController::class, 'update'])->name('ulasan.update');
// Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

// // Checkout Routes
// // Route::post('/checkout/selected', [PaymentController::class, 'checkoutSelected'])->name('checkout.selected');
// // Route::get('/checkout/direct/{produk_id}', [PaymentController::class, 'directCheckout'])->name('checkout.direct');

// // // Ulasan Routes (pindah ke riwayat nanti)
// // Route::get('/ulasan/create/{produk_id}', [UlasanController::class, 'create'])->name('ulasan.create');

// Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
// Route::get('/keranjang/{id}', [KeranjangController::class, 'show'])->name('keranjang.show');
// Route::get('/keranjang/{id}/edit', [KeranjangController::class, 'edit'])->name('keranjang.edit');
// Route::post('/keranjang/{produk_id}', [KeranjangController::class, 'store'])->name('keranjang.store');
// Route::put('/keranjang/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
// Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
// Route::delete('/keranjang/clear', [KeranjangController::class, 'clear'])->name('keranjang.clear'); // PASTIKAN DELETE

// // // Checkout Routes - PASTIKAN POST
// // Route::post('/checkout/selected', [PaymentController::class, 'checkoutSelected'])->name('checkout.selected');
// // Route::get('/checkout/direct/{produk_id}', [PaymentController::class, 'directCheckout'])->name('checkout.direct');

// // Checkout Routes - DIPISAH SEPENUHNYA
// Route::post('/checkout/cart', [PaymentController::class, 'checkoutFromCart'])->name('checkout.cart'); // Dari keranjang
// Route::post('/checkout/direct', [PaymentController::class, 'checkoutDirect'])->name('checkout.direct'); // Dari detail produk