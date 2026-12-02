<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('productos.index');
Route::get('/productos/{product}', [ProductController::class, 'show'])->name('productos.show');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/cuenta', [AccountController::class, 'edit'])->name('cuenta.edit');
    Route::put('/cuenta', [AccountController::class, 'update'])->name('cuenta.update');
    Route::delete('/cuenta', [AccountController::class, 'destroy'])->name('cuenta.destroy');

    Route::get('/carrito', [CartController::class, 'index'])->name('carrito.index');
    Route::post('/carrito', [CartController::class, 'store'])->name('carrito.store');
    Route::patch('/carrito/{id}', [CartController::class, 'update'])->name('carrito.update');
    Route::delete('/carrito/{id}', [CartController::class, 'destroy'])->name('carrito.destroy');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pedidos', [OrderController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('pedidos.show');
});
