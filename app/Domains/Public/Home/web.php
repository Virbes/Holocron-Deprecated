<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Public\Home\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');



// use App\Http\Controllers\Public\Profile\ProfileController;
// use App\Http\Controllers\Public\Profile\ProfileSettingsController;

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'index'])->name('my.profile');
//     Route::get('/profile/edit', [ProfileSettingsController::class, 'edit'])->name('profile.settings');
//     Route::patch('/profile/update', [ProfileSettingsController::class, 'update'])->name('profile.settings.update');
// });
