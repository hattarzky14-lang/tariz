<?php

use App\Http\Controllers\PosController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Route untuk Halaman Kasir / POS
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/add/{product}', [PosController::class, 'addToCart'])->name('pos.add');
    Route::patch('/pos/update/{product}', [PosController::class, 'updateCart'])->name('pos.update');
    Route::delete('/pos/remove/{product}', [PosController::class, 'removeFromCart'])->name('pos.remove');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout'); // INI DARI GAMBAR LU
    Route::get('/pos/struk/{transaction}', [PosController::class, 'struk'])->name('pos.struk');

    // Route CRUD Master Data
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    // Route profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route bawaan Breeze
    Route::get('/dashboard', function () {
        return redirect()->route('pos.index');
    })->name('dashboard');
});

require __DIR__.'/auth.php';