<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * PRODUK
     * Semua user bisa melihat produk (index, show)
     * Admin only: create, store, edit, update, destroy
     */
    // Public-to-authenticated product routes (read access for authenticated users)
    Route::get('produk', [ProdukController::class, 'index'])->name('produk.index');

    // Admin-only product routes
    Route::middleware('role:admin')->group(function () {
        Route::get('produk/create', [ProdukController::class, 'create'])->name('produk.create');
        Route::post('produk', [ProdukController::class, 'store'])->name('produk.store');
        Route::get('produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
        Route::put('produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
        Route::delete('produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    });

    /**
     * ADMIN Only
     */
    Route::middleware('role:admin')->group(function () {
        Route::resource('stok-masuk', StokMasukController::class)
            ->except(['show', 'edit', 'update', 'destroy']);

        Route::resource('stok-keluar', StokKeluarController::class)
            ->except(['show', 'edit', 'update', 'destroy']);
    });
});

// Place the product `show` route after more-specific admin routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');
});

require __DIR__.'/auth.php';