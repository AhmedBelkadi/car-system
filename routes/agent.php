<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\DashboardController;
use App\Http\Controllers\Agent\ReservationController;
use App\Http\Controllers\Agent\RentalController;
use App\Http\Controllers\Agent\CarController;

Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Reservations
    Route::get('/reservations/pending', [ReservationController::class, 'pending'])->name('reservations.pending');

    // Rentals
    Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::put('/rentals/{rental}/return', [RentalController::class, 'return'])->name('rentals.return');
    Route::get('/rentals/active', [RentalController::class, 'active'])->name('rentals.active');

    // Cars
    Route::get('/cars/status', [CarController::class, 'status'])->name('cars.status');
    Route::get('/cars/available', [CarController::class, 'available'])->name('cars.available');
    Route::get('/cars/maintenance', [CarController::class, 'maintenance'])->name('cars.maintenance');
}); 