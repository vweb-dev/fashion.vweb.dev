<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
Route::get('/',fn()=>view('storefront',['settings'=>\App\Models\StoreSetting::values()]))->name('home');
Route::get('/shop',[CatalogController::class,'index'])->name('shop.index');
Route::get('/shop/{slug}',[CatalogController::class,'show'])->name('shop.product');
Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::post('/cart',[CartController::class,'add'])->name('cart.add');
Route::delete('/cart',[CartController::class,'clear'])->name('cart.clear');
Route::delete('/cart/{id}',[CartController::class,'remove'])->whereNumber('id')->name('cart.remove');
if(config('shop.checkout_enabled')){Route::get('/checkout',[\App\Http\Controllers\CheckoutController::class,'show'])->name('checkout.show');Route::post('/checkout',[\App\Http\Controllers\CheckoutController::class,'store'])->middleware('throttle:10,1')->name('checkout.store');Route::get('/order-received',[\App\Http\Controllers\CheckoutController::class,'success'])->name('checkout.success');}

Route::prefix('admin')->name('admin.')->group(function(){ $c=\App\Http\Controllers\AdminController::class; Route::get('/login',[$c,'login'])->name('login'); Route::post('/login',[$c,'authenticate'])->middleware('throttle:5,1')->name('authenticate'); Route::middleware(\App\Http\Middleware\RequireAdmin::class)->group(function()use($c){Route::get('/',[$c,'dashboard'])->name('dashboard');Route::post('/logout',[$c,'logout'])->name('logout');Route::get('/catalog',[$c,'catalog'])->name('catalog');Route::post('/collections',[$c,'collection'])->name('collection');Route::post('/products',[$c,'product'])->name('product');Route::post('/products/{product}/variants',[$c,'variant'])->name('variant');Route::patch('/variants/{variant}',[$c,'inventory'])->name('inventory');Route::get('/orders',[$c,'orders'])->name('orders');Route::patch('/orders/{order}',[$c,'status'])->name('status');});});

Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\RequireAdmin::class)->group(function(){ $c=\App\Http\Controllers\ContentController::class; Route::get('/content',[$c,'index'])->name('content');Route::post('/content',[$c,'save'])->name('content.save');Route::patch('/products/{product}',[$c,'product'])->name('product.update');Route::patch('/collections/{collection}',[$c,'collection'])->name('collection.update');});
Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\RequireAdmin::class)->group(function(){ $c=\App\Http\Controllers\MediaController::class;Route::get('/media',[$c,'index'])->name('media');Route::post('/media',[$c,'store'])->name('media.store');Route::patch('/media/{asset}',[$c,'update'])->name('media.update');});

Route::get('/wishlist',[\App\Http\Controllers\WishlistController::class,'index'])->name('wishlist.index');Route::post('/wishlist/{product}',[\App\Http\Controllers\WishlistController::class,'toggle'])->name('wishlist.toggle');Route::patch('/cart/{id}',[\App\Http\Controllers\CartController::class,'update'])->whereNumber('id')->name('cart.update');

Route::get('/sitemap.xml',[\App\Http\Controllers\SitemapController::class,'index'])->name('seo.sitemap');Route::get('/robots.txt',[\App\Http\Controllers\SitemapController::class,'robots'])->name('seo.robots');

Route::post('/cart/look',[CartController::class,'addLook'])->name('cart.look');

Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\RequireAdmin::class)->group(function(){Route::get('/bundles',[\App\Http\Controllers\BundleController::class,'index'])->name('bundles');Route::post('/bundles',[\App\Http\Controllers\BundleController::class,'store'])->name('bundles.store');});

Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\RequireAdmin::class)->group(function(){Route::patch('/bundles/{id}',[\App\Http\Controllers\BundleController::class,'update'])->whereNumber('id')->name('bundles.update');Route::delete('/bundles/{id}',[\App\Http\Controllers\BundleController::class,'destroy'])->whereNumber('id')->name('bundles.destroy');});

Route::get('/bundles',[\App\Http\Controllers\BundleController::class,'showcase'])->name('shop.bundles');
Route::patch('/admin/bundles/{id}/publish',[\App\Http\Controllers\BundleController::class,'publish'])->middleware(\App\Http\Middleware\RequireAdmin::class)->whereNumber('id')->name('admin.bundles.publish');

if(config('shop.checkout_enabled') && config('shop.bundle_checkout_enabled')){
Route::post('/bundles/{id}/checkout',[\App\Http\Controllers\BundleCheckoutController::class,'start'])->whereNumber('id')->name('bundle.checkout.start');
Route::get('/bundle-checkout',[\App\Http\Controllers\BundleCheckoutController::class,'show'])->name('bundle.checkout.show');
Route::post('/bundle-checkout',[\App\Http\Controllers\BundleCheckoutController::class,'store'])->middleware('throttle:10,1')->name('bundle.checkout.store');
Route::delete('/bundle-checkout',[\App\Http\Controllers\BundleCheckoutController::class,'cancel'])->name('bundle.checkout.cancel');
}
