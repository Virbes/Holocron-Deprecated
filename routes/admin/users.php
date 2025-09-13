<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Users\UserController;

Route::get('/users', [UserController::class, 'users'])->name('admin.users');
Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
Route::get('/users/export', [UserController::class, 'export'])->name('admin.users.export');