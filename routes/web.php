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

   // Placeholder Fitur 2 (UI Testing — nanti diganti TravelProfileController BE Ridho)
    Route::get('/profile/travel', function () {
        $profile = auth()->user()->travelProfile;
        $originAreas = \App\Models\OriginArea::orderBy('name')->get();
        return view('profile.edit', compact('profile', 'originAreas'));
    })->name('travel-profile.edit');
    Route::put('/profile/travel', fn () => back()->with('status', 'Simulasi UI: Profil perjalanan berhasil disimpan.'))->name('travel-profile.update');
    
    Route::get('/traffic', fn () => redirect()->route('dashboard'))->name('traffic.index');
    Route::get('/parking', fn () => redirect()->route('dashboard'))->name('parking.index');
});