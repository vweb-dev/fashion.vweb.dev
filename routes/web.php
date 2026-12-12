<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
Route::view('/', 'storefront')->name('home');
Route::get('/shop',[CatalogController::class,'index'])->name('shop.index');
Route::get('/shop/{slug}',[CatalogController::class,'show'])->name('shop.product');
Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::post('/cart',[CartController::class,'add'])->name('cart.add');
Route::delete('/cart',[CartController::class,'clear'])->name('cart.clear');
Route::delete('/cart/{id}',[CartController::class,'remove'])->whereNumber('id')->name('cart.remove');
if(config('shop.checkout_enabled')){Route::get('/checkout',[\App\Http\Controllers\CheckoutController::class,'show'])->name('checkout.show');Route::post('/checkout',[\App\Http\Controllers\CheckoutController::class,'store'])->middleware('throttle:10,1')->name('checkout.store');Route::get('/order-received',[\App\Http\Controllers\CheckoutController::class,'success'])->name('checkout.success');}
