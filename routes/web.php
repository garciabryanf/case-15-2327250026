<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AccountReviewController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/daftar', 'accounts.register')->name('register');
    Route::post('/daftar', [AccountController::class, 'register'])->middleware('throttle:10,1')->name('register.store');

    Route::view('/masuk', 'accounts.login')->name('login');
    Route::post('/masuk', [AccountController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/akun/status', [AccountController::class, 'status'])->name('account.status');
    Route::post('/keluar', [AccountController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('can:review-accounts')->group(function () {
        Route::get('/akun', [AccountReviewController::class, 'index'])->name('accounts.index');
        Route::patch('/akun/{account}', [AccountReviewController::class, 'update'])->name('accounts.update');
    });
});
