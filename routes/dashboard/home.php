<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/home', fn() => Inertia::render('welcome'))->name('dashboard.home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn() => Inertia::render('dashboard'))->name('dashboard');
});
