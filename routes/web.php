<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/destinasi', [DestinasiController::class, 'index'])->name('destinasi.index');
Route::get('/destinasi/{destinasi}', [DestinasiController::class, 'show'])->name('destinasi.show');

Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/staf', [PageController::class, 'staf'])->name('staf');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'kirimKontak'])->name('kontak.kirim');

// ---------- Booking ----------
Route::get('/booking/sukses/{kode}', [BookingController::class, 'sukses'])->name('booking.sukses');
Route::get('/booking/{destinasi?}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

Route::middleware('auth')->group(function () {
    Route::get('/riwayat-booking', [BookingController::class, 'riwayat'])->name('booking.riwayat');
    Route::get('/tiket/{booking}', [BookingController::class, 'tiket'])->name('booking.tiket');
});

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.proses');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin ----------
Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('booking/export', [Admin\BookingController::class, 'export'])->name('booking.export');

    Route::resource('destinasi', Admin\DestinasiController::class)->except('show')->parameters(['destinasi' => 'destinasi']);
    Route::resource('booking', Admin\BookingController::class)->except('show')->parameters(['booking' => 'booking']);
    Route::resource('users', Admin\UserController::class)->except('show')->parameters(['users' => 'user']);
    Route::resource('staf', Admin\StafController::class)->except('show')->parameters(['staf' => 'staf']);
    Route::resource('kontak', Admin\KontakController::class)->except('show')->parameters(['kontak' => 'kontak']);
});
