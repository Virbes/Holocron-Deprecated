<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Events\Controllers\ParticipantEventController;

Route::get('/participant/events', [ParticipantEventController::class, 'events'])->name('participant.events');
Route::get('/participant/events/{slug}', [ParticipantEventController::class, 'event'])->name('participant.event');
Route::get('/participant/events/{slug}/call-for-participation', [ParticipantEventController::class, 'callForParticipation'])->name('participant.event.call-for-participation');
