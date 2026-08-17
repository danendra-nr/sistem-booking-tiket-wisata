<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Rute Pengguna Umum (Tanpa Login)
Route::get('/', [BookingController::class, 'index'])->name('home');
Route::get('/booking/tiket/{ticket_id}', [BookingController::class, 'showBookingForm'])->name('booking.form');
Route::post('/booking/tiket', [BookingController::class, 'store'])->name('booking.submit');
Route::get('/booking/sukses/{booking_code}', [BookingController::class, 'success'])->name('booking.success');
Route::get('/booking/pdf/{booking_code}', [BookingController::class, 'downloadPdf'])->name('booking.pdf');
Route::get('/booking/cari', [BookingController::class, 'searchForm'])->name('booking.search');
Route::get('/booking/hasil-cari', [BookingController::class, 'search'])->name('booking.search.submit');

// Rute Autentikasi Admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Rute Panel Manajemen Admin (Diproteksi Auth Middleware)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/booking/scan', [AdminController::class, 'scanQr'])->name('admin.booking.scan');
    Route::patch('/booking/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.booking.status');

    // CRUD Tiket
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('admin.tickets');
    Route::post('/tickets', [AdminController::class, 'storeTicket'])->name('admin.tickets.store');
    Route::patch('/tickets/{id}', [AdminController::class, 'updateTicket'])->name('admin.tickets.update');
    Route::delete('/tickets/{id}', [AdminController::class, 'deleteTicket'])->name('admin.tickets.delete');

    // Kelola Info Wisata
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::patch('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
});
