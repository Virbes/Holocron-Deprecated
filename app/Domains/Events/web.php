<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Events Routes for participant users
|--------------------------------------------------------------------------
|
*/
use App\Domains\Events\Http\Controllers\PublicEventController;
use App\Domains\Events\Http\Controllers\PublicResultsController;
use App\Domains\Events\Http\Controllers\RegisterController;


Route::get('/events', [PublicEventController::class, 'events'])->name('events');
Route::get('/events/{slug}', [PublicEventController::class, 'event'])->name('event');
Route::get('/events/{slug}/call-for-participation', [PublicEventController::class, 'callForParticipation'])->name('event.call-for-participation');

Route::middleware('auth')->group(function () {
    Route::get('/events/{slug}/register', [RegisterController::class, 'register'])->name('event.register');
    Route::post('/events/{slug}/register', [RegisterController::class, 'store'])->name('event.register.store');
});

Route::get('/results', [PublicResultsController::class, 'results'])->name('results');
Route::get('/results/{slug}', [PublicResultsController::class, 'result'])->name('result');

/*
|--------------------------------------------------------------------------
| Private Events Routes for organizer users
|--------------------------------------------------------------------------
|
*/

use App\Domains\Events\Http\Controllers\PrivateEventController;
use App\Domains\Events\Http\Controllers\PrivateParticipantController;

Route::get('/x/events', [PrivateEventController::class, 'events'])->name('admin.events');
Route::get('/x/events/create', [PrivateEventController::class, 'create'])->name('admin.events.create');
Route::get('/x/events/{event}/edit', [PrivateEventController::class, 'edit'])->name('admin.events.edit');
Route::delete('/x/events/{event}', [PrivateEventController::class, 'destroy'])->name('admin.events.destroy');

Route::get('/x/events/{event}/participants', [PrivateParticipantController::class, 'participants'])->name('admin.event.participants');

// Participant management routes
Route::patch('/x/events/{event}/participants/{participant}/category', [PrivateParticipantController::class, 'updateCategory'])->name('admin.event.participant.update-category');
Route::patch('/x/events/{event}/participants/{participant}/transfer', [PrivateParticipantController::class, 'transferToEvent'])->name('admin.event.participant.transfer');
Route::patch('/x/events/{event}/participants/{participant}/cancel', [PrivateParticipantController::class, 'cancelParticipation'])->name('admin.event.participant.cancel');
Route::delete('/x/events/{event}/participants/{participant}', [PrivateParticipantController::class, 'deleteParticipant'])->name('admin.event.participant.delete');

// Rutas para guardar cada tab
Route::post('/x/events/general-info', [PrivateEventController::class, 'storeGeneralInfo'])->name('admin.events.store-general-info');
Route::put('/x/events/{event}/general-info', [PrivateEventController::class, 'updateGeneralInfo'])->name('admin.events.update-general-info');
Route::post('/x/events/{event}/files', [PrivateEventController::class, 'storeFiles'])->name('admin.events.store-files');
Route::post('/x/events/{event}/description', [PrivateEventController::class, 'storeDescription'])->name('admin.events.store-description');
Route::post('/x/events/{event}/prize-description', [PrivateEventController::class, 'storePrizeDescription'])->name('admin.events.store-prize-description');
Route::post('/x/events/{event}/sponsors', [PrivateEventController::class, 'storeSponsors'])->name('admin.events.store-sponsors');

Route::post('/x/events/{event}/categories', [PrivateEventController::class, 'storeCategories'])->name('admin.events.store-categories');
Route::post('/x/events/{event}/categories/{category}', [PrivateEventController::class, 'updateCategory'])->name('admin.events.update-category');
Route::delete('/x/events/{event}/categories/{category}', [PrivateEventController::class, 'destroyCategory'])->name('admin.events.destroy-category');

Route::post('/x/events/{event}/routes', [PrivateEventController::class, 'storeRoutes'])->name('admin.events.store-routes');
Route::post('/x/events/{event}/publish', [PrivateEventController::class, 'publishEvent'])->name('admin.events.publish');
