<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Organizer\OrganizerDashboardController;
use App\Http\Controllers\Auth\RoleSelectionController;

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
        Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');
        
        // Event Management
        Route::get('/events', [OrganizerDashboardController::class, 'events'])->name('events');
        Route::get('/events/create', [OrganizerDashboardController::class, 'createEvent'])->name('events.create');
        
        // Participant Management
        Route::get('/participants', [OrganizerDashboardController::class, 'participants'])->name('participants');
        
        // Role switching (for users with multiple roles)
        Route::post('/switch-role', [RoleSelectionController::class, 'switch'])->name('switch-role');
    });
