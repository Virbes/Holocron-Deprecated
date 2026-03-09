<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Participant\Dashboard\Http\Controllers\DashboardController;
use App\Domains\Participant\Events\Http\Controllers\EventController;
use App\Domains\Participant\Home\Http\Controllers\HomeController;

Route::get('/participant/home', [HomeController::class, 'home'])->name('participant.home');
Route::get('/participant/dashboard', [DashboardController::class, 'dashboard'])->name('participant.dashboard');
Route::get('/participant/events', [EventController::class, 'index'])->name('participant.events');
Route::get('/participant/results', [DashboardController::class, 'index'])->name('participant.results');