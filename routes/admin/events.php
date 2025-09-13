<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\Events\EventController;
use App\Http\Controllers\Admin\Events\ParticipantController;

/*
|--------------------------------------------------------------------------
| Events Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/events', [EventController::class, 'events'])->name('admin.events');
Route::get('/events/create', [EventController::class, 'create'])->name('admin.events.create');
Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');

Route::get('/events/{event}/participants', [ParticipantController::class, 'participants'])->name('admin.event.participants');

// Participant management routes
Route::patch('/events/{event}/participants/{participant}/category', [ParticipantController::class, 'updateCategory'])->name('admin.event.participant.update-category');
Route::patch('/events/{event}/participants/{participant}/transfer', [ParticipantController::class, 'transferToEvent'])->name('admin.event.participant.transfer');
Route::patch('/events/{event}/participants/{participant}/cancel', [ParticipantController::class, 'cancelParticipation'])->name('admin.event.participant.cancel');
Route::delete('/events/{event}/participants/{participant}', [ParticipantController::class, 'deleteParticipant'])->name('admin.event.participant.delete');

// Rutas para guardar cada tab
Route::post('/events/general-info', [EventController::class, 'storeGeneralInfo'])->name('admin.events.store-general-info');
Route::put('/events/{event}/general-info', [EventController::class, 'updateGeneralInfo'])->name('admin.events.update-general-info');
Route::post('/events/{event}/files', [EventController::class, 'storeFiles'])->name('admin.events.store-files');
Route::post('/events/{event}/description', [EventController::class, 'storeDescription'])->name('admin.events.store-description');
Route::post('/events/{event}/prize-description', [EventController::class, 'storePrizeDescription'])->name('admin.events.store-prize-description');
Route::post('/events/{event}/sponsors', [EventController::class, 'storeSponsors'])->name('admin.events.store-sponsors');

Route::post('/events/{event}/categories', [EventController::class, 'storeCategories'])->name('admin.events.store-categories');
Route::post('/events/{event}/categories/{category}', [EventController::class, 'updateCategory'])->name('admin.events.update-category');
Route::delete('/events/{event}/categories/{category}', [EventController::class, 'destroyCategory'])->name('admin.events.destroy-category');

Route::post('/events/{event}/routes', [EventController::class, 'storeRoutes'])->name('admin.events.store-routes');
Route::post('/events/{event}/publish', [EventController::class, 'publishEvent'])->name('admin.events.publish');
