<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;

// ===== HOME = TOKO + KERANJANG =====
Route::get('/', [CartController::class, 'home'])->name('home');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');

// ===== HARUS LOGIN =====
Route::middleware('auth')->group(function () {
    Route::get('/riwayat', [CartController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{id}/cetak', [CartController::class, 'cetakBukti'])->name('riwayat.cetak');
    

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // --- MAHASISWA : cetak harus di atas resource ---
    Route::get('mahasiswa/cetak', [MahasiswaController::class, 'cetak'])->name('mahasiswa.cetak');
    Route::resource('mahasiswa', MahasiswaController::class);

    // --- PRODUCT : cetak & data harus di atas resource ---
    Route::get('/product/cetak', [ProductController::class, 'cetak'])->name('product.cetak');
    Route::get('/products/data', [ProductController::class, 'getData'])->name('products.data');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::resource('products', ProductController::class)->except(['index']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';