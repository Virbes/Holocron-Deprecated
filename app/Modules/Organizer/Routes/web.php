<?php

use App\Modules\Organizer\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/organizer/home', [DashboardController::class, 'home'])->name('organizer.home');
});
