<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AccountReviewController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\Admin\ReservationReviewController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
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
    Route::get('/pembayaran/{payment}/bukti', [PaymentController::class, 'download'])->name('payments.proof');

    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/{announcement}/gambar', [AnnouncementController::class, 'image'])->name('announcements.image');
    Route::get('/pengumuman/{announcement}/video', [AnnouncementController::class, 'video'])->name('announcements.video');

    Route::middleware('can:make-reservations')->group(function () {
        Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservations.index');
        Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservasi/{reservation}/pembayaran', [PaymentController::class, 'show'])->name('reservations.payments.show');
        Route::post('/reservasi/{reservation}/pembayaran', [PaymentController::class, 'store'])->name('reservations.payments.store');
    });

    Route::prefix('admin')->name('admin.')->middleware('can:access-admin')->group(function () {
        Route::get('/akun', [AccountReviewController::class, 'index'])->name('accounts.index');
        Route::patch('/akun/{account}', [AccountReviewController::class, 'update'])->name('accounts.update');

        Route::get('/reservasi', [ReservationReviewController::class, 'index'])->name('reservations.index');
        Route::patch('/reservasi/{reservation}', [ReservationReviewController::class, 'update'])->name('reservations.update');

        Route::get('/pembayaran', [PaymentReviewController::class, 'index'])->name('payments.index');
        Route::patch('/pembayaran/{payment}', [PaymentReviewController::class, 'update'])->name('payments.update');

        Route::get('/pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/pengumuman/tambah', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/pengumuman/{announcement}/ubah', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });
});
