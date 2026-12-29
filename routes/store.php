<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// BERANDA
Route::get('/', [StoreController::class, 'home'])
    ->name('store.home');

// KATALOG
Route::get('/katalog', [StoreController::class, 'catalog'])
    ->name('store.catalog');

// DETAIL PRODUK
Route::get('/produk/{product}', [StoreController::class, 'show'])
    ->name('store.show');

// TENTANG KAMI
Route::get('/tentang', [StoreController::class, 'about'])
    ->name('store.about');

// KONTAK
Route::get('/kontak', [StoreController::class, 'contact'])
    ->name('store.contact');

// KERANJANG
Route::get('/keranjang', [StoreController::class, 'cart'])
    ->block(15, 15)
    ->name('store.cart');

// TAMBAH KERANJANG
Route::post('/keranjang/{product}', [StoreController::class, 'add'])
    ->block(15, 15)
    ->name('store.add');

// UBAH KERANJANG
Route::patch('/keranjang/{product}', [StoreController::class, 'update'])
    ->block(15, 15)
    ->name('store.update');

// HAPUS KERANJANG
Route::delete('/keranjang/{product}', [StoreController::class, 'remove'])
    ->block(15, 15)
    ->name('store.remove');

// CHECKOUT
Route::get('/checkout', [StoreController::class, 'checkout'])
    ->name('store.checkout');

// SIMPAN PESANAN
Route::post('/checkout', [StoreController::class, 'place'])
    ->middleware('throttle:10,1')
    ->block(15, 15)
    ->name('store.place');

// DETAIL PESANAN
Route::get('/pesanan/{order}', [StoreController::class, 'receipt'])
    ->name('store.receipt');

// BUKTI PEMBAYARAN
Route::post('/pesanan/{order}/bukti', [StoreController::class, 'proof'])
    ->middleware('throttle:10,1')
    ->block(15, 15)
    ->name('store.proof');