<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KamarController;
use Illuminate\Support\Facades\Route;

// Group route Public / Guest
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/reward', [HomeController::class, 'reward'])->name('reward');
Route::get('/kamar', [KamarController::class, 'index'])->name('kamar');
Route::get('/kamar/{slug}', [KamarController::class, 'show'])->name('kamar.detail');

Route::get('/booking', [BookingController::class, 'create'])->name('booking');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/pembayaran', [BookingController::class, 'pembayaran'])->name('booking.pembayaran');
Route::post('/booking/pembayaran', [BookingController::class, 'storePembayaran'])->name('booking.pembayaran.store');
Route::get('/booking/riwayat', [BookingController::class, 'riwayat'])->name('booking.riwayat');

// Group route Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Group route Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kamar', [KamarController::class, 'index'])->name('kamar');
});