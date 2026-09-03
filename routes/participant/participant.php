<?php

use App\Modules\Auth\Controllers\RoleSelectionController;
use App\Modules\Participant\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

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
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Event Discovery and Registration
        Route::get('/events', [DashboardController::class, 'availableEvents'])->name('events');
        Route::get('/my-registrations', [DashboardController::class, 'myRegistrations'])->name('registrations');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');

        // Role switching (for users with multiple roles)
        Route::post('/switch-role', [RoleSelectionController::class, 'switch'])->name('switch-role');
    });
