<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RoleSelectionController;

// Role selection routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/select-role', [RoleSelectionController::class, 'show'])->name('role.selection');
    Route::post('/select-role', [RoleSelectionController::class, 'store'])->name('role.store');
    Route::post('/clear-role', [RoleSelectionController::class, 'clear'])->name('role.clear');
});

// Include role-based routes
require __DIR__ . '/admin/admin.php';
require __DIR__ . '/organizer/organizer.php';
require __DIR__ . '/participant/participant.php';

// Include other route files
require __DIR__ . '/web/auth.php';
require __DIR__ . '/web/public.php';
require __DIR__ . '/web/profile-settings.php';