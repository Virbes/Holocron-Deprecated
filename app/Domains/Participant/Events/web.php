<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Participant\Events\Http\Controllers\EventController;

Route::get('/participant/events', [EventController::class, 'events'])->name('participant.events');
Route::get('/participant/events/{slug}', [EventController::class, 'event'])->name('participant.event');
Route::get('/participant/events/{slug}/call-for-participation', [EventController::class, 'callForParticipation'])->name('participant.event.call-for-participation');
