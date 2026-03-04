<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OrderController; // ✅ Tambahan baru

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::post('/logout', 'logout')->name('logout');
});


/*
|--------------------------------------------------------------------------
| SHOP (USER)
|--------------------------------------------------------------------------
*/

Route::controller(ShopController::class)->group(function () {

    Route::get('/', 'index')->name('shop.index');

    Route::middleware('auth')->group(function () {

        // CART
        Route::get('/cart', 'cart')->name('cart.view');
        Route::post('/cart/add/{id}', 'addToCart')->name('cart.add');
        Route::post('/cart/remove/{id}', 'removeFromCart')->name('cart.remove');
        Route::post('/cart/delete/{id}', 'delete')->name('cart.delete');

        // CHECKOUT
        Route::post('/checkout', 'checkout')->name('checkout');

        // STRUK
        Route::get('/struk/{id}', 'struk')->name('struk');
        Route::get('/struk/{id}/download', 'downloadStruk')
            ->name('struk.download');

        // ✅ RIWAYAT PESANAN USER (BARU)
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{id}', [OrderController::class, 'show'])
            ->name('orders.show');
    });
});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->controller(AdminController::class)
    ->group(function () {

        // DASHBOARD
        Route::get('/', 'dashboard')->name('dashboard');

        // LAPORAN BULANAN
        Route::get('/laporan', 'laporanBulanan')->name('laporan');

        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');

        // ORDER
        Route::get('/order/{id}', 'show')->name('order.show');
        Route::post('/order/{id}/update-status', 'updateStatus')
            ->name('order.updateStatus');
        Route::delete('/order/{id}/delete', 'deleteOrder')
            ->name('order.delete');

        // PRODUCTS
        Route::get('/products', 'products')->name('products');
        Route::post('/products/store', 'storeProduct')
            ->name('products.store');
        Route::post('/products/update/{id}', 'updateProduct')
            ->name('products.update');
        Route::delete('/products/delete/{id}', 'deleteProduct')
            ->name('products.delete');
});
