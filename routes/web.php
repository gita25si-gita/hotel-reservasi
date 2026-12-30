<?php

use App\Http\Controllers\Admin\AddonController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KamarController;
use Illuminate\Support\Facades\Route;

// Group route Auth (Tamu yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Group route Pengguna Terautentikasi
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
    Route::get('/reward', [HomeController::class, 'reward'])->name('reward');

    // Katalog Kamar
    Route::get('/kamar', [KamarController::class, 'index'])->name('kamar');
    Route::get('/kamar/{slug}', [KamarController::class, 'show'])->name('kamar.detail');

    // Reservasi, Pembayaran & Riwayat (Tamu)
    Route::get('/booking', [BookingController::class, 'create'])->name('booking');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/pembayaran', [BookingController::class, 'pembayaran'])->name('booking.pembayaran');
    Route::post('/booking/pembayaran', [BookingController::class, 'storePembayaran'])->name('booking.pembayaran.store');
    Route::get('/booking/riwayat', [BookingController::class, 'riwayat'])->name('booking.riwayat');
});

// Group route Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::patch('rooms/{room}/status', [RoomController::class, 'toggleStatus'])->name('rooms.toggleStatus');
        Route::resource('rooms', RoomController::class);
        Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'destroy']);
        Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');

        // Fasilitas tambahan
        Route::patch('addons/{addon}/toggle', [AddonController::class, 'toggle'])->name('addons.toggle');
        Route::resource('addons', AddonController::class)->only(['index', 'store', 'update', 'destroy']);

        // Ulasan tamu
        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');
        Route::patch('reviews/{review}/visibility', [ReviewController::class, 'toggleVisibility'])->name('reviews.visibility');

        // Laporan
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');

        // Pengguna
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    });