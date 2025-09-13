<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\RoleSelectionController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| These routes are for superadmin users only.
| All routes have the '/admin' prefix and require 'superadmin' role.
|
*/

Route::prefix('admin')
    ->middleware(['auth', 'verified', 'role.has:superadmin'])
    ->group(function () {

        require_once __DIR__ . '/events.php';
        require_once __DIR__ . '/users.php';


        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/roles', [AdminDashboardController::class, 'roles'])->name('admin.roles');
        Route::post('/switch-role', [RoleSelectionController::class, 'switch'])->name('admin.switch-role');
    });
