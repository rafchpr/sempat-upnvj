<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Auth Routes (Shabrina)
Route::middleware('guest')->group(function () {
    Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('login');
    Route::get('/login/email', [GoogleAuthController::class, 'showEmailLogin'])->name('login.email');
    Route::post('/login', [GoogleAuthController::class, 'loginWithEmail'])->name('login.attempt');
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::post('/logout', [GoogleAuthController::class, 'logout'])->middleware('auth')->name('logout');

// Placeholder Routes sementara (agar link floating navbar tidak error sebelum fitur lain di-merge)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Fitur 1 (Ridho)
    Route::resource('schedules', ClassScheduleController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/profile/travel', fn () => redirect()->route('dashboard'))->name('travel-profile.edit');
    Route::get('/traffic', fn () => redirect()->route('dashboard'))->name('traffic.index');
    Route::get('/parking', fn () => redirect()->route('dashboard'))->name('parking.index');
});