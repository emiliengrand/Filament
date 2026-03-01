<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\RegistrationExportController;

Route::get('/', [EventController::class, 'home'])->name('home');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/events/{event:slug}/register', [RegistrationController::class, 'create'])
    ->name('registrations.create');

Route::post('/events/{event:slug}/register', [RegistrationController::class, 'store'])
    ->name('registrations.store');

Route::get('/invites/{token}', [RegistrationController::class, 'invite'])
    ->name('invites.show');

Route::post('/invites/{token}/yes', [RegistrationController::class, 'rsvpYes'])
    ->name('invites.yes');

Route::post('/invites/{token}/no', [RegistrationController::class, 'rsvpNo'])
    ->name('invites.no');

Route::get('/registrations/{token}/cancel', [RegistrationController::class, 'cancel'])
    ->name('registrations.cancel');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/registrations/export', [RegistrationExportController::class, 'export'])
        ->name('admin.registrations.export');

});