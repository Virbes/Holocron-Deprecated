<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Profile\ProfileController;
use App\Http\Controllers\Web\Profile\ProfileSettingsController;


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])->name('my.profile');

    Route::get('/profile/edit', [ProfileSettingsController::class, 'edit'])->name('profile.settings');
    Route::patch('/profile/update', [ProfileSettingsController::class, 'update'])->name('profile.settings.update');
});
