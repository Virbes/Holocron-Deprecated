<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Results\Controllers\ParticipantResultController;

Route::get('/participant/results', [ParticipantResultController::class, 'index'])->name('participant.results');