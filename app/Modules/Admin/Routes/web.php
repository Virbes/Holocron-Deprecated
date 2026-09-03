<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Admin\Controllers\DashboardController;
use App\Modules\Admin\Controllers\UserController;
use App\Modules\Auth\Controllers\RoleSelectionController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| These routes are for superadmin users only.
| All routes have the '/admin' prefix and require 'superadmin' role.
|
*/

Route::middleware(['auth', 'verified', 'role.has:superadmin'])->group(function () {
    // require_once __DIR__ . '/users.php';

    Route::get('/admin/home', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/roles', [DashboardController::class, 'roles'])->name('admin.roles');
    Route::post('/admin/switch-role', [RoleSelectionController::class, 'switch'])->name('admin.switch-role');

    Route::get('/admin/users', [UserController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    Route::get('/admin/users/export', [UserController::class, 'export'])->name('admin.users.export');
});
