<?php

use App\Http\Controllers\Auth\GoogleAuthController;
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
    Route::get('/dashboard', fn () => view('layouts.app'))->name('dashboard');

    // Placeholder Fitur 1 (UI Testing — nanti diganti ClassScheduleController oleh BE Ridho)
    Route::get('/schedules', function () {
        $buildings = \App\Models\Building::orderBy('code')->get();
        $schedules = auth()->user()->classSchedules()->with('building')->orderBy('schedule_date')->orderBy('start_time')->get();
        return view('schedules.index', compact('buildings', 'schedules'));
    })->name('schedules.index');
    Route::post('/schedules', fn () => back()->with('status', 'Simulasi UI: Form tambah jadwal berhasil dikirim.'))->name('schedules.store');
    Route::put('/schedules/{schedule}', fn () => back()->with('status', 'Simulasi UI: Form edit jadwal berhasil dikirim.'))->name('schedules.update');
    Route::delete('/schedules/{schedule}', fn () => back()->with('status', 'Simulasi UI: Jadwal berhasil dihapus.'))->name('schedules.destroy');

    Route::get('/profile/travel', fn () => redirect()->route('dashboard'))->name('travel-profile.edit');
    Route::get('/traffic', fn () => redirect()->route('dashboard'))->name('traffic.index');
    Route::get('/parking', fn () => redirect()->route('dashboard'))->name('parking.index');
});