<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\AffiliateController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produto/{id}', [ProductController::class, 'show'])->name('product.show');
Route::post('/carrinho/adicionar', [CartController::class, 'add'])->name('cart.add');
Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::get('/carrinho/count', [CartController::class, 'count'])->name('cart.count');
Route::post('/carrinho/remover/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/sucesso/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/api/delivery-fee', [CheckoutController::class, 'getDeliveryFee'])->name('api.delivery-fee');

// Programa de Afiliados
Route::get('/afiliados', [AffiliateController::class, 'index'])->name('affiliate.index')->middleware('auth');
Route::get('/afiliados/ranking', [AffiliateController::class, 'ranking'])->name('affiliate.ranking');
Route::get('/indicacao/{referralCode}', [AffiliateController::class, 'registerWithReferral'])->name('affiliate.register');

// WhatsApp Bot Webhook

