<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Participant\Results\Http\Controllers\ResultController;

Route::get('/participant/results', [ResultController::class, 'index'])->name('participant.results');