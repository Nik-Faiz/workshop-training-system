<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RegistrationController;

// THIS IS IMPORTANT - Adds login, register, etc.
Auth::routes();

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class, 'index']);
    
    Route::resource('workshops', WorkshopController::class);
    Route::resource('participants', ParticipantController::class);
    Route::resource('registrations', RegistrationController::class);
});