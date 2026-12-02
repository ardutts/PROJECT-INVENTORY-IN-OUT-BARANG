<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminDashboardController;

Route::get('/', function () { 
    return redirect()->route('inventaris'); 
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register/seller', function () { return view('register_seller'); });
Route::get('/register/customer', function () { return view('register_customer'); });
Route::post('/register/seller', [AuthController::class, 'registerSeller']);
Route::post('/register/customer', [AuthController::class, 'registerCustomer']);

Route::middleware('auth')->group(function () {
    
    Route::get('/inventaris', [ProductController::class, 'index'])->name('inventaris');

    Route::middleware('role:Admin,Seller')->group(function () {
        Route::get('/seller/dashboard', [ProductController::class, 'sellerDashboard'])->name('seller.dashboard');
        Route::post('/products/{id}/sell', [ProductController::class, 'sell']);
        Route::post('/products/{id}/return', [ProductController::class, 'returnProduct']);
    });

    Route::middleware('role:Pelanggan,Customer')->group(function () {
        Route::get('/riwayat-saya', [ProductController::class, 'customerHistory'])->name('customer.history');
        Route::post('/products/{id}/buy', [ProductController::class, 'buy']);
        Route::get('/transaksi/{id}/struk', [ProductController::class, 'downloadStruk'])->name('transaksi.struk');
    });

    Route::middleware('role:Admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::put('/users/bulk-change-role', [UserController::class, 'bulkChangeRole'])->name('users.bulk-update');
        Route::put('/users/{id}/change-role', [UserController::class, 'changeRole'])->name('users.update-role');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak'); 
        
        Route::delete('/inventaris/{id}', [ProductController::class, 'destroy'])->name('inventaris.destroy');
    });
});