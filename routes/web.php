<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Login)
Route::get('/', function () {
    // Cek apakah user sudah login?
    if (auth()->check()) {
        return redirect()->route('dashboard'); // Kalau sudah, lempar ke dashboard
    }
    return view('auth.login'); // Kalau belum, suruh login
});

// Grup Route untuk User yang sudah Login
Route::middleware(['auth'])->group(function () {
    
    // 1. Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2. Manajemen Barang (Products)
    // Semua role bisa akses index (list barang)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    
    // Fitur Export (Download)
    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');

    // Admin & Manager bisa Create, Edit, Delete Barang
    Route::middleware(['role:admin,manager'])->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // 3. Manajemen User (Hanya Admin)
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export'); // Tambahkan ini manual
    Route::middleware(['role:admin'])->resource('users', UserController::class);

    // 4. Profile Routes (INI YANG HILANG SEBELUMNYA)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';