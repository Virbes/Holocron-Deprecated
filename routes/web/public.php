<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\Events\EventController;
use App\Http\Controllers\Public\Events\RegisterController;
use App\Http\Controllers\Public\Results\ResultsController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');

Route::get('/events', [EventController::class, 'events'])->name('events');
Route::get('/events/{slug}', [EventController::class, 'event'])->name('event');
Route::get('/events/{slug}/call-for-participation', [EventController::class, 'callForParticipation'])->name('event.call-for-participation');

Route::get('/results', [ResultsController::class, 'results'])->name('results');
Route::get('/results/{slug}', [ResultsController::class, 'result'])->name('result');

Route::middleware('auth')->group(function () {
    Route::get('/events/{slug}/register', [RegisterController::class, 'register'])->name('event.register');
    Route::post('/events/{slug}/register', [RegisterController::class, 'store'])->name('event.register.store');
});
