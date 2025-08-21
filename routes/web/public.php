<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\Events\EventController;
use App\Http\Controllers\Web\Events\RegisterController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');

Route::get('/events', [EventController::class, 'events'])->name('events');
Route::get('/events/{slug}', [EventController::class, 'event'])->name('event');
Route::get('/events/{slug}/call-for-participation', [EventController::class, 'callForParticipation'])->name('event.call-for-participation');

Route::middleware('auth')->group(function () {
    Route::get('/events/{slug}/register', [RegisterController::class, 'register'])->name('event.register');
    Route::post('/events/{slug}/register', [RegisterController::class, 'store'])->name('event.register.store');
});
