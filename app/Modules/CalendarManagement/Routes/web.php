<?php

use App\Modules\CalendarManagement\Controllers\CalendarEventController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('admin/calendar')->name('calendar.')->controller(CalendarEventController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/calendar-view', 'calendar')->name('calendar');
    Route::get('/events-json', 'eventsJson')->name('events.json');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}', 'show')->name('show');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
});
