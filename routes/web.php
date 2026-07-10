<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\BookingController;

Route::redirect('/', '/admin/login');

Route::prefix('admin')->group(function () {
    // Guest Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Authenticated Admin Routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Venues & Fields Management
        Route::get('/venues', [VenueController::class, 'index'])->name('admin.venues');
        Route::get('/venues/{id}/edit', [VenueController::class, 'editVenue'])->name('admin.venues.edit');
        Route::post('/venues/{id}/update', [VenueController::class, 'updateVenue'])->name('admin.venues.update');
        
        Route::get('/fields/create', [VenueController::class, 'createField'])->name('admin.fields.create');
        Route::post('/fields/store', [VenueController::class, 'storeField'])->name('admin.fields.store');
        Route::get('/fields/{id}/edit', [VenueController::class, 'editField'])->name('admin.fields.edit');
        Route::post('/fields/{id}/update', [VenueController::class, 'updateField'])->name('admin.fields.update');
        Route::delete('/fields/{id}/delete', [VenueController::class, 'deleteField'])->name('admin.fields.delete');

        // Bookings Management
        Route::get('/bookings', [BookingController::class, 'index'])->name('admin.bookings');
        Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('admin.bookings.show');
        Route::post('/bookings/{id}/status', [BookingController::class, 'updateStatus'])->name('admin.bookings.status');

        // Calendar
        Route::get('/calendar', [BookingController::class, 'calendar'])->name('admin.calendar');

        // Reports
        Route::get('/laporan', [BookingController::class, 'report'])->name('admin.laporan');
    });
});
