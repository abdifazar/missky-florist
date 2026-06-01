<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

// Redirect awal
Route::get('/', function () {
    return redirect()->route('home');
});

// ================= USER =================

// BERANDA
Route::get('/home', [UserProductController::class, 'home'])
    ->name('home');

// KATALOG
Route::get('/katalog', [UserProductController::class, 'index'])
    ->name('products.index');

// DETAIL PRODUK
Route::get('/produk/{slug}', [UserProductController::class, 'show'])
    ->name('products.show');


/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = Auth::user();

    // ADMIN
    if ($user->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // KARYAWAN
    if ($user->role == 'karyawan') {
        return redirect()->route('karyawan.dashboard');
    }

    // USER
    return redirect()->route('home');

})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| ROUTE LOGIN REQUIRED
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD PRODUK
        Route::resource('products', AdminProductController::class);

        // CRUD KATEGORI
        Route::resource('categories', CategoryController::class);

        // CRUD USER
        Route::resource('users', UserController::class);

        // PEMBAYARAN
        Route::get('/payments', [OrderController::class, 'payments'])
            ->name('payments.index');

        Route::get('/payments/{id}', [OrderController::class, 'showPayment'])
            ->name('payments.show');

        Route::put('/payments/cod/{id}', [OrderController::class, 'codSuccess']
            )->name('payments.cod');

        // ================= LAPORAN =================
        Route::get('/laporan', [ReportController::class, 'index'])
        ->name('laporan');

    Route::get('/laporan/download', [ReportController::class, 'download'])
        ->name('report.download');

        Route::get('/laporan/excel', [ReportController::class,'exportExcel'])->name('report.excel');

        
    });



    /*
    |--------------------------------------------------------------------------
    | KARYAWAN
    |--------------------------------------------------------------------------
    */

   Route::middleware(['role:karyawan'])
    ->prefix('karyawan')
    ->name('karyawan.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard',
            [KaryawanController::class, 'dashboard']
        )->name('dashboard');

        // ORDERS
        Route::get('/orders',
            [KaryawanController::class, 'orders']
        )->name('orders');

        Route::get('/riwayat',
            [KaryawanController::class,'riwayat']
        )->name('riwayat');

        Route::get('/orders/{id}/whatsapp',
            [OrderController::class, 'whatsapp']
        )->name('orders.whatsapp');

        // UPDATE STATUS
        Route::put('/orders/{id}/status',
            [KaryawanController::class, 'updateStatus']
        )->name('orders.status');

        Route::put(
            '/orders/{id}/selesai',
            [KaryawanController::class, 'selesai']
        )->name('orders.selesai');

        Route::get('/chat',
            [\App\Http\Controllers\KaryawanChatController::class, 'index']
        )->name('chat');

        Route::get('/chat/{chat}',
            [\App\Http\Controllers\KaryawanChatController::class, 'show']
        )->name('chat.show');


});


    /*
    |--------------------------------------------------------------------------
    | PELANGGAN / USER
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:user'])->group(function () {

        // ================= ORDER =================

        Route::get('/order/{id}', [OrderController::class, 'form'])
            ->name('order.form');

        Route::post('/order/whatsapp', [OrderController::class, 'whatsapp'])
            ->name('order.whatsapp');

        Route::get('/my-orders', [OrderController::class, 'index'])
            ->name('pelanggan.orders');


        // ================= CART =================

        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/cart/add/{id}', [CartController::class, 'add'])
            ->name('cart.add');

        Route::post('/cart/increase/{id}', [CartController::class, 'increase'])
            ->name('cart.increase');

        Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])
            ->name('cart.decrease');

        Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
            ->name('cart.remove');

        Route::delete('/cart/clear', [CartController::class, 'clear'])
            ->name('cart.clear');

        Route::put('/cart/request/{id}', [CartController::class, 'updateRequest'])
            ->name('cart.request');


        // ================= CHECKOUT =================

        Route::get('/checkout', [OrderController::class, 'checkout'])
            ->name('orders.checkout');

        Route::post('/checkout', [OrderController::class, 'store'])
            ->name('orders.store');


        // ================= PESANAN USER =================
Route::middleware(['auth'])->group(function () {

    // LIST PESANAN
    Route::get('/my-orders', [OrderController::class, 'index'])
        ->name('pelanggan.orders');

    // DETAIL PESANAN
    Route::get('/my-orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show');

});

        
        
    });


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::controller(ProfileController::class)->group(function () {

        Route::get('/profile', 'edit')
            ->name('profile.edit');

        Route::patch('/profile', 'update')
            ->name('profile.update');

        Route::delete('/profile', 'destroy')
            ->name('profile.destroy');
    });

    Route::middleware('auth')->group(function () {

    Route::get(
        '/chat/product/{product}',
        [ChatController::class, 'openProductChat']
    )->name('chat.product');

    Route::get(
        '/chat/{chat}',
        [ChatController::class, 'index']
    )->name('chat.show');

    Route::post(
        '/chat/send',
        [ChatController::class, 'send']
    )->name('chat.send');

    Route::get('/chat', [ChatController::class, 'list'])
    ->name('chat.list');
});



});

require __DIR__.'/auth.php';