<?php

use Illuminate\Support\Facades\Route;

use App\Admin\Dashboard\Http\Controllers\DashboardController;
use App\PublicAuth\Http\Controllers\RoleSelectionController;
use App\Admin\Dashboard\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| These routes are for superadmin users only.
| All routes have the '/admin' prefix and require 'superadmin' role.
|
*/

Route::prefix('x')->middleware(['auth', 'verified', 'role.has:superadmin'])->group(function () {
    // require_once __DIR__ . '/users.php';

    Route::get('/home', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/roles', [DashboardController::class, 'roles'])->name('admin.roles');
    Route::post('/switch-role', [RoleSelectionController::class, 'switch'])->name('admin.switch-role');

    Route::get('/users', [UserController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    Route::get('/users/export', [UserController::class, 'export'])->name('admin.users.export');
});
