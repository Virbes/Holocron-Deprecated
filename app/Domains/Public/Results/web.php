<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Public\Results\Http\Controllers\ResultController;

Route::get('/results', [ResultController::class, 'results'])->name('results');
Route::get('/results/{slug}', [ResultController::class, 'result'])->name('result');
