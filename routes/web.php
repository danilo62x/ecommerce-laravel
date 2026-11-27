<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// ─── Storefront (public) ─────────────────────────────────────
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/produtos', [ShopController::class, 'catalog'])->name('catalog');
Route::get('/categoria/{slug}', [ShopController::class, 'category'])->name('category');
Route::get('/busca', [ShopController::class, 'search'])->name('search');
Route::get('/produto/{slug}', [ShopController::class, 'product'])->name('product');
Route::get('/carrinho', [ShopController::class, 'cart'])->name('cart');
Route::get('/pedido/confirmado', [ShopController::class, 'orderConfirmed'])->name('order.confirmed');
Route::get('/sobre', [ShopController::class, 'about'])->name('about');
Route::get('/contato', [ShopController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Auth-gated (mock) ───────────────────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');

    Route::get('/conta', [ShopController::class, 'accountOverview'])->name('account');
    Route::get('/conta/pedidos', [ShopController::class, 'accountOrders'])->name('account.orders');
    Route::get('/conta/enderecos', [ShopController::class, 'accountAddresses'])->name('account.addresses');
    Route::get('/conta/favoritos', [ShopController::class, 'accountWishlist'])->name('account.wishlist');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', [], 404));
