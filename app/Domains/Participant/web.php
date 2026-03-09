<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Participant\Dashboard\Http\Controllers\DashboardController;
use App\Domains\Participant\Events\Http\Controllers\EventController;
use App\Domains\Participant\Home\Http\Controllers\HomeController;

Route::get('/participant/home', [HomeController::class, 'home'])->name('participant.home');

Route::get('/participant/events', [EventController::class, 'events'])->name('participant.events');
Route::get('/participant/events/{slug}', [EventController::class, 'event'])->name('participant.event');
Route::get('/participant/events/{slug}/call-for-participation', [EventController::class, 'callForParticipation'])->name('participant.event.call-for-participation');





Route::get('/participant/results', [DashboardController::class, 'index'])->name('participant.results');