<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public storefront (navbar + footer) ─────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/produtos', [SiteController::class, 'products'])->name('products');
Route::get('/produtos/{slug}', [SiteController::class, 'product'])->name('product');
Route::get('/orcamento', [QuoteController::class, 'index'])->name('quote');
Route::get('/meus-pedidos', [SiteController::class, 'myOrders'])->name('my-orders');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (auth-gated, mock → /login?redirect=) ───────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/pedidos', [AppOrderController::class, 'index'])->name('app.orders');
    Route::get('/app/producao', [AppController::class, 'production'])->name('app.production');
    Route::get('/app/orcamentos', [AppController::class, 'quotes'])->name('app.quotes');
    Route::get('/app/produtos', [AppController::class, 'products'])->name('app.products');
    Route::get('/app/clientes', [AppController::class, 'clients'])->name('app.clients');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.app.not-found', ['pageTitle' => '404'], 404));
