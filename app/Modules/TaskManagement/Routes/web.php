<?php

use App\Modules\TaskManagement\Controllers\TaskManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('admin/task')->name('task.')->controller(TaskManagementController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/all', 'all')->name('all');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}', 'show')->name('show');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
    Route::post('/{id}/complete', 'complete')->name('complete');
    Route::post('/{id}/start', 'start')->name('start');
    Route::post('/{id}/cancel', 'cancel')->name('cancel');
});
