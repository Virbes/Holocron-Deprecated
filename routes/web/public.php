<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\Events\EventController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');

Route::get('/events', [EventController::class, 'events'])->name('events');