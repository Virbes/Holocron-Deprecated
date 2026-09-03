<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Events\Controllers\EventController;
use App\Modules\Events\Controllers\RegisterController;


Route::get('/events', [EventController::class, 'events'])->name('events');
Route::get('/events/{slug}', [EventController::class, 'event'])->name('event');
Route::get('/events/{slug}/call-for-participation', [EventController::class, 'callForParticipation'])->name('event.call-for-participation');

Route::middleware('auth')->group(function () {
    Route::get('/events/{slug}/register', [RegisterController::class, 'register'])->name('event.register');
    Route::post('/events/{slug}/register', [RegisterController::class, 'store'])->name('event.register.store');
});


/*
|--------------------------------------------------------------------------
| Private Events Routes for organizer users
|--------------------------------------------------------------------------
|
*/

use App\Modules\Events\Controllers\PrivateEventController;
use App\Modules\Events\Controllers\PrivateParticipantController;

Route::get('/admin/events', [PrivateEventController::class, 'events'])->name('admin.events');
Route::get('/admin/events/create', [PrivateEventController::class, 'create'])->name('admin.events.create');
Route::get('/admin/events/{event}/edit', [PrivateEventController::class, 'edit'])->name('admin.events.edit');
Route::delete('/admin/events/{event}', [PrivateEventController::class, 'destroy'])->name('admin.events.destroy');

Route::get('/admin/events/{event}/participants', [PrivateParticipantController::class, 'participants'])->name('admin.event.participants');

// Participant management routes
Route::patch('/admin/events/{event}/participants/{participant}/category', [PrivateParticipantController::class, 'updateCategory'])->name('admin.event.participant.update-category');
Route::patch('/admin/events/{event}/participants/{participant}/transfer', [PrivateParticipantController::class, 'transferToEvent'])->name('admin.event.participant.transfer');
Route::patch('/admin/events/{event}/participants/{participant}/cancel', [PrivateParticipantController::class, 'cancelParticipation'])->name('admin.event.participant.cancel');
Route::delete('/admin/events/{event}/participants/{participant}', [PrivateParticipantController::class, 'deleteParticipant'])->name('admin.event.participant.delete');

// Rutas para guardar cada tab
Route::post('/admin/events/general-info', [PrivateEventController::class, 'storeGeneralInfo'])->name('admin.events.store-general-info');
Route::put('/admin/events/{event}/general-info', [PrivateEventController::class, 'updateGeneralInfo'])->name('admin.events.update-general-info');
Route::post('/admin/events/{event}/files', [PrivateEventController::class, 'storeFiles'])->name('admin.events.store-files');
Route::post('/admin/events/{event}/description', [PrivateEventController::class, 'storeDescription'])->name('admin.events.store-description');
Route::post('/admin/events/{event}/prize-description', [PrivateEventController::class, 'storePrizeDescription'])->name('admin.events.store-prize-description');
Route::post('/admin/events/{event}/sponsors', [PrivateEventController::class, 'storeSponsors'])->name('admin.events.store-sponsors');

Route::post('/admin/events/{event}/categories', [PrivateEventController::class, 'storeCategories'])->name('admin.events.store-categories');
Route::post('/admin/events/{event}/categories/{category}', [PrivateEventController::class, 'updateCategory'])->name('admin.events.update-category');
Route::delete('/admin/events/{event}/categories/{category}', [PrivateEventController::class, 'destroyCategory'])->name('admin.events.destroy-category');

Route::post('/admin/events/{event}/routes', [PrivateEventController::class, 'storeRoutes'])->name('admin.events.store-routes');
Route::post('/admin/events/{event}/publish', [PrivateEventController::class, 'publishEvent'])->name('admin.events.publish');
