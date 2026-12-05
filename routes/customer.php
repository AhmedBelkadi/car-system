<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\DashboardController;
use App\Http\Controllers\Agent\ReservationController;
use App\Http\Controllers\Agent\RentalController;
use App\Http\Controllers\Agent\CarController;
use App\Http\Controllers\User\ReviewController;



 Route::middleware(['auth', 'role:customer'])->prefix('user')->name('user.')->group(function () {

    // Profile Management Routes
    Route::get('/profile', [App\Http\Controllers\User\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\User\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\User\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/change-password', [App\Http\Controllers\User\ProfileController::class, 'changePassword'])->name('profile.change-password');
    
    // Reviews Management Routes
    Route::get('/reviews', [App\Http\Controllers\User\ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create', [App\Http\Controllers\User\ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [App\Http\Controllers\User\ReviewController::class, 'store'])->name('reviews.store');

 
    // Reservations
    Route::get('/reservations', [App\Http\Controllers\User\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create/{car}', [App\Http\Controllers\User\ReservationController::class, 'create'])->name('reservations.create');
    
    Route::post('/reservations', [App\Http\Controllers\User\ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [App\Http\Controllers\User\ReservationController::class, 'show'])->name('reservations.show');
    Route::delete('/reservations/{reservation}', [App\Http\Controllers\User\ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::put('/reservations/{reservation}/cancel', [App\Http\Controllers\User\ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Rentals
    Route::get('/rentals', [App\Http\Controllers\User\RentalController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/{rental}', [App\Http\Controllers\User\RentalController::class, 'show'])->name('rentals.show');

    // Reviews
    Route::get('/rentals/{rental}/review', [App\Http\Controllers\User\ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/rentals/{rental}/review', [App\Http\Controllers\User\ReviewController::class, 'store'])->name('reviews.store');
});


