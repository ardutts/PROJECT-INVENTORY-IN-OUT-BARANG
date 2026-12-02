<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

// --- RUTE PUBLIK (Bisa diakses tanpa token) ---
Route::post('/auth/login', [AuthController::class, 'apiLogin']);
Route::post('/auth/register/seller', [AuthController::class, 'registerSeller']);
Route::post('/auth/register/customer', [AuthController::class, 'registerCustomer']);


// --- RUTE TERPROTEKSI (Wajib pakai token) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'apiLogout']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store'])->middleware('role:Admin');
    Route::post('/products/{id}/sell', [ProductController::class, 'sell'])->middleware('role:Admin,Seller');

    Route::get('/users', [UserController::class, 'index'])->middleware('role:Admin');
    Route::put('/users/{id}/change-role', [UserController::class, 'changeRole'])->middleware('role:Admin');
});