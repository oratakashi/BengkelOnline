<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('app');
});

// API Routes
Route::prefix('api')->group(function () {
    // Auth routes (public)
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('auth/user', [AuthController::class, 'user'])->name('auth.user');

    // Public routes
    Route::get('transaksi/by-code/{code}', [TransaksiController::class, 'findByCode'])->name('transaksi.find-by-code');
    Route::get('transaksi/{transaksi}/pdf', [TransaksiController::class, 'generatePdf'])->name('transaksi.pdf');

    // Protected routes
    Route::apiResource('layanan', LayananController::class);
    Route::apiResource('transaksi', TransaksiController::class);
    Route::apiResource('spareparts', App\Http\Controllers\SparepartController::class);
    Route::apiResource('users', UserController::class);
});
