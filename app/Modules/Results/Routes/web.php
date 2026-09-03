<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Results\Controllers\ResultController;

Route::get('/results', [ResultController::class, 'results'])->name('results');
Route::get('/results/{slug}', [ResultController::class, 'result'])->name('result');
