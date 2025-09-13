<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Participant\ParticipantDashboardController;
use App\Http\Controllers\Auth\RoleSelectionController;

/*
|--------------------------------------------------------------------------
| Participant Routes
|--------------------------------------------------------------------------
|
| These routes are for participant users.
| All routes have the '/participant' prefix and require 'participant' role.
|
*/

Route::prefix('participant')
    ->name('participant.')
    ->middleware(['auth', 'verified', 'role.has:participant'])
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [ParticipantDashboardController::class, 'index'])->name('dashboard');
        
        // Event Discovery and Registration
        Route::get('/events', [ParticipantDashboardController::class, 'availableEvents'])->name('events');
        
        // Registration Management
        Route::get('/my-registrations', [ParticipantDashboardController::class, 'myRegistrations'])->name('registrations');
        
        // Profile Management
        Route::get('/profile', [ParticipantDashboardController::class, 'profile'])->name('profile');
        
        // Role switching (for users with multiple roles)
        Route::post('/switch-role', [RoleSelectionController::class, 'switch'])->name('switch-role');
    });
