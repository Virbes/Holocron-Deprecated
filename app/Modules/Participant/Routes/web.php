<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Participant\Controllers\HomeController;

Route::get('/participant/home', [HomeController::class, 'home'])->name('participant.home');
