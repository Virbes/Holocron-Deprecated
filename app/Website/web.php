<?php

use Illuminate\Support\Facades\Route;

use App\Website\Home\Http\Controllers\HomeController;

use App\Http\Controllers\Public\Events\RegisterController;


use App\Http\Controllers\Public\Profile\ProfileController;
use App\Http\Controllers\Public\Profile\ProfileSettingsController;


Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');


// Route::middleware('auth')->group(function () {
//     Route::get('/events/{slug}/register', [RegisterController::class, 'register'])->name('event.register');
//     Route::post('/events/{slug}/register', [RegisterController::class, 'store'])->name('event.register.store');
// });


// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'index'])->name('my.profile');
//     Route::get('/profile/edit', [ProfileSettingsController::class, 'edit'])->name('profile.settings');
//     Route::patch('/profile/update', [ProfileSettingsController::class, 'update'])->name('profile.settings.update');
// });
