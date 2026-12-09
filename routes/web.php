<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/acceso', [LoginController::class, 'create'])->name('login');
    Route::post('/acceso', [LoginController::class, 'store'])->middleware('throttle:login')->block()->name('login.store');
    Route::get('/verificar', [LoginController::class, 'showVerification'])->name('login.verify');
    Route::post('/verificar', [LoginController::class, 'verify'])->middleware('throttle:login-code')->block()->name('login.verify.store');
});

Route::middleware(['auth', 'auth.session'])->group(function (): void {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::middleware('can:manage-users')->group(function (): void {
        Route::resource('usuarios', UserController::class)->parameters(['usuarios' => 'user'])
            ->names('users')->only(['index', 'create', 'store', 'edit', 'update']);
    });

    Route::middleware('can:operate-store')->group(function (): void {
        Route::resource('categorias', CategoryController::class)->parameters(['categorias' => 'category'])
            ->names('categories')->only(['index', 'create', 'store', 'edit', 'update']);
        Route::resource('productos', ProductController::class)->parameters(['productos' => 'product'])
            ->names('products')->only(['index', 'create', 'store', 'edit', 'update']);
        Route::resource('ventas', SaleController::class)->names('sales')->only(['index', 'create', 'store']);
    });

    Route::post('/salir', [LoginController::class, 'destroy'])->block()->name('logout');
});

