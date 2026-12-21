<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes - Sweet Delights
|--------------------------------------------------------------------------
*/

// 1. HALAMAN PUBLIK (Bisa diakses semua pengunjung)
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'products' => Product::latest()->get(), // Mengirim data produk dari database ke beranda
    ]);
})->name('home');

// Halaman Katalog & Menu Kue (Mengambil data langsung dari Database)
Route::get('/katalog', function () {
    return Inertia::render('Katalog', [
        'products' => Product::latest()->get(),
    ]);
})->name('katalog');

Route::get('/menu-kue', function () {
    return Inertia::render('Katalog', [
        'products' => Product::latest()->get(),
    ]);
})->name('menu-kue');

// Halaman Keranjang & Checkout (Membaca data keranjang dari localStorage di Vue)
Route::get('/keranjang', fn() => Inertia::render('Cart'))->name('keranjang');
Route::get('/checkout', fn() => Inertia::render('Checkout'))->name('checkout');


// 2. HALAMAN ADMIN & DASHBOARD (Wajib Login / Terautentikasi)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama Admin (Menampilkan tabel & data produk)
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard', [
            'products' => Product::latest()->get()
        ]);
    })->name('dashboard');

    // Pengelolaan Katalog Produk Admin (CRUD Lengkap)
    Route::prefix('admin')->name('admin.products.')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('index');
        Route::post('/products', [ProductController::class, 'store'])->name('store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // Pengaturan Profil Admin (Bawaan Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 3. RUTE OTENTIKASI (Login, Register, Password Reset, dll)
require __DIR__.'/auth.php';