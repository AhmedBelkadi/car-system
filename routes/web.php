<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\User\BlogController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LanguageTestController;
use Illuminate\Support\Facades\Session;

Route::middleware('web')->group(function () {
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Public Routes
Route::get('/', [App\Http\Controllers\User\HomeController::class, 'index'])->name('home.index');
Route::get('/about', [App\Http\Controllers\User\AboutController::class, 'index'])->name('about.index');
Route::get('/contact', [App\Http\Controllers\User\ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [App\Http\Controllers\User\ContactController::class, 'store'])->name('contact.store');
Route::get('/services', [App\Http\Controllers\User\ServiceController::class, 'index'])->name('services.index');
Route::get('/cars', [App\Http\Controllers\User\CustomerCarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car:slug}', [App\Http\Controllers\User\CustomerCarController::class, 'show'])->name('cars.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    // Agent Routes
    require __DIR__.'/admin.php';
    require __DIR__.'/agent.php';
    require __DIR__.'/customer.php';

});
