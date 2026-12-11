<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Guest: halaman pertama adalah login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ===== HALAMAN USER (admin dilarang) =====
Route::middleware(['auth', 'noadmin'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/books/{book}', [HomeController::class, 'show'])->name('books.show');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/{book}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/{book}/qty', [CartController::class, 'updateQty'])->name('cart.qty');
    Route::delete('/cart/{book}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/orders', [CartController::class, 'orders'])->name('orders');
    Route::post('/orders/{order}/proof', [CartController::class, 'uploadProof'])->name('orders.proof');
});

// ===== ADMIN (user dilarang) =====
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{order}/confirm', [AdminController::class, 'confirmPayment'])->name('admin.orders.confirm');
    Route::post('/orders/{order}/verify', [AdminController::class, 'verify'])->name('admin.orders.verify');
    Route::post('/orders/{order}/reject', [AdminController::class, 'reject'])->name('admin.orders.reject');
    Route::post('/orders/{order}/complete', [AdminController::class, 'complete'])->name('admin.orders.complete');

    Route::resource('/categories', CategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('/books', AdminBookController::class)->except(['show', 'create', 'edit']);
});
