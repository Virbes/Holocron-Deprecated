<?php

use App\Modules\Auth\Controllers\RoleSelectionController;
use App\Modules\Organizer\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Organizer Routes
|--------------------------------------------------------------------------
|
| These routes are for organizer users.
| All routes have the '/organizer' prefix and require 'organizer' role.
|
*/

Route::prefix('organizer')
    ->name('organizer.')
    ->middleware(['auth', 'verified', 'role.has:organizer'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Event Management
        Route::get('/events', [DashboardController::class, 'events'])->name('events');
        Route::get('/events/create', [DashboardController::class, 'createEvent'])->name('events.create');

        // Participant Management
        Route::get('/participants', [DashboardController::class, 'participants'])->name('participants');

        // Role switching (for users with multiple roles)
        Route::post('/switch-role', [RoleSelectionController::class, 'switch'])->name('switch-role');
    });
