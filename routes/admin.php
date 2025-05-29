<?php

    use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\MaintenanceController;


    // Admin Routes
    Route::middleware(['auth', 'role:admin'])->name('admin.')->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


        // Settings Management
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Pages Management
        Route::prefix('pages')->name('pages.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\PageController::class, 'index'])->name('index');
            Route::get('/{page}/edit', [App\Http\Controllers\Admin\PageController::class, 'edit'])->name('edit');
            Route::put('/{page}', [App\Http\Controllers\Admin\PageController::class, 'update'])->name('update');
        });

        // Cars Management
        Route::resource('cars', CarController::class);
        Route::post('cars/{car}/images', [CarController::class, 'uploadImages'])->name('cars.images.upload');
        Route::delete('cars/images/{image}', [CarController::class, 'deleteImage'])->name('cars.images.delete');

        // Categories Management
        Route::resource('categories', CategoryController::class);

        // Users Management
        Route::resource('users', UserController::class);
        Route::put('users/{user}/update-role', [UserController::class, 'updateRole'])->name('users.update-role');

        // Reservations Management
        Route::resource('reservations', ReservationController::class);
        Route::put('reservations/{reservation}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
        Route::put('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

        // Rentals Management
        Route::get('rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::get('rentals/create', [RentalController::class, 'create'])->name('rentals.create');
        Route::post('rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::put('rentals/{rental}/approve', [RentalController::class, 'approve'])->name('rentals.approve');

        // Reviews Management
        Route::resource('reviews', ReviewController::class);

        // Maintenance Records
        
        Route::resource('maintenances', MaintenanceController::class);

        
    });

// Pages Management
Route::prefix('pages')->name('pages.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\PageController::class, 'index'])->name('index');
    Route::get('/{page}/edit', [App\Http\Controllers\Admin\PageController::class, 'edit'])->name('edit');
    Route::put('/{page}', [App\Http\Controllers\Admin\PageController::class, 'update'])->name('update');
});
