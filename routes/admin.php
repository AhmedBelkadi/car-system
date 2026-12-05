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

          // Reports & Analytics
          Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
          Route::get('/reports/export-pdf', [App\Http\Controllers\Admin\ReportController::class, 'exportPdf'])->name('reports.export.pdf');
          Route::get('/reports/export-excel', [App\Http\Controllers\Admin\ReportController::class, 'exportExcel'])->name('reports.export.excel');
  
          // Activity Logs
          Route::get('/activity-logs', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
          Route::get('/activity-logs/{log}', [App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('activity-logs.show');
  
          // User Feedback
          Route::get('/reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
          Route::put('/reviews/{review}/toggle-visibility', [App\Http\Controllers\Admin\ReviewController::class, 'toggleVisibility'])->name('reviews.toggle-visibility');
  
          // Notifications
          Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
          Route::post('/notifications/mark-all-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
          Route::post('/notifications/{notification}/mark-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');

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
        Route::get('/cars/{car:slug}/images', [CarController::class, 'showImages'])->name('cars.images.index');
        Route::post('/cars/{car:slug}/images', [CarController::class, 'storeImages'])->name('cars.images.store');
        Route::delete('/car-images/{image}', [CarController::class, 'deleteImage'])->name('cars.images.delete');
        Route::post('/car-images/{image}/set-primary', [CarController::class, 'setPrimaryImage'])->name('cars.images.set-primary');

        // Categories Management
        Route::resource('categories', CategoryController::class);

        // Users Management
        Route::resource('users', UserController::class);
        Route::put('users/{user}/update-role', [UserController::class, 'updateRole'])->name('users.update-role');

        // Reservations Management
        Route::get('reservations/export', [ReservationController::class, 'export'])->name('reservations.export');
        Route::resource('reservations', ReservationController::class);
        Route::put('reservations/{reservation}/approve', [ReservationController::class, 'approve'])->name('reservations.approve');
        Route::put('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::put('reservations/{reservation}/convert', [ReservationController::class, 'convertToRental'])->name('reservations.convert');

        // Rentals Management
        Route::get('rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::get('rentals/create', [RentalController::class, 'create'])->name('rentals.create');
        Route::get('rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');
        Route::post('rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::put('rentals/{rental}/complete', [RentalController::class, 'complete'])->name('rentals.complete');
        Route::put('rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
        Route::get('rentals/{rental}/contract', [RentalController::class, 'downloadContract'])->name('rentals.contract');

            // Blog Management
        Route::prefix('blog')->name('blog.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('edit');
            Route::put('/{post}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('update');
            Route::delete('/{post}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('destroy');
        });

        // Reviews Management
        Route::resource('reviews', ReviewController::class);

        // Maintenance Records
        Route::resource('maintenances', MaintenanceController::class);

        
    });


