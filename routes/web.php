<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\SessionCheckoutController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CustomDesignController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\DesainController;
use App\Http\Controllers\Admin\DesainController as AdminDesainController;

// Halaman utama
Route::get('/', [CatalogController::class, 'index'])->name('home');

// Katalog dan detail produk
Route::get('/produk', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.products.index');
    }

    return redirect()->route('catalog.index');
})->middleware('auth')->name('dashboard');

// Fitur pelanggan