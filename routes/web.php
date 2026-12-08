<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Auth Routes (Shabrina)
Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('login');
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/logout', [GoogleAuthController::class, 'logout'])->middleware('auth')->name('logout');

// Placeholder Routes sementara (agar link floating navbar tidak error sebelum fitur lain di-merge)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('layouts.app'))->name('dashboard');
    Route::get('/schedules', fn () => redirect()->route('dashboard'))->name('schedules.index');

    // Fitur 1 (Ridho)
    Route::resource('schedules', ClassScheduleController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/profile/travel', fn () => redirect()->route('dashboard'))->name('travel-profile.edit');
    Route::get('/traffic', [TrafficController::class, 'index'])->name('traffic.index');
    Route::get('/traffic/data', [TrafficController::class, 'data'])->name('traffic.data');
    Route::get('/parking', [ParkingController::class, 'index'])->name('parking.index');
    Route::get('/parking/data', [ParkingController::class, 'data'])->name('parking.data');
    
    Route::get('/traffic', fn () => redirect()->route('dashboard'))->name('traffic.index');
    Route::get('/parking', fn () => redirect()->route('dashboard'))->name('parking.index');
});