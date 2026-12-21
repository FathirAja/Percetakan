<?php

use App\Http\Controllers\StoreController;
use App\Livewire\CartPage;
use App\Livewire\CatalogPage;
use App\Livewire\CheckoutPage;
use App\Livewire\HomePage;
use App\Livewire\ProductDetailPage;
use App\Livewire\TrackOrderPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/katalog', CatalogPage::class)->name('catalog');
Route::get('/produk/{slug}', ProductDetailPage::class)->name('product.show');
Route::get('/keranjang', CartPage::class)->name('cart');
Route::get('/checkout', CheckoutPage::class)->name('checkout');
Route::get('/lacak', TrackOrderPage::class)->name('track');

Route::get('/bayar/{orderCode}', [StoreController::class, 'mockPayment'])->name('payment.mock');
Route::post('/bayar/{orderCode}/konfirmasi', [StoreController::class, 'confirmMockPayment'])->name('payment.confirm');
Route::get('/invoice/{orderCode}', [StoreController::class, 'invoice'])->name('order.invoice');

Route::get('/masuk', [StoreController::class, 'showLogin'])->name('login');
Route::post('/masuk', [StoreController::class, 'login']);
Route::get('/daftar', [StoreController::class, 'showRegister'])->name('register');
Route::post('/daftar', [StoreController::class, 'register']);
Route::post('/keluar', [StoreController::class, 'logout'])->name('logout');
