<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Participant\Home\Http\Controllers\HomeController;

Route::get('/participant/home', [HomeController::class, 'home'])->name('participant.home');
