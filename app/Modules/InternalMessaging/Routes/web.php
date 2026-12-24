<?php

use App\Modules\InternalMessaging\Controllers\InternalMessagingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('admin/messaging')->name('messaging.')->controller(InternalMessagingController::class)->group(function () {
    // AJAX polling endpoints (real-time without refresh) - must come before /{id}
    Route::get('/api/poll', 'pollInbox')->name('poll.inbox');
    Route::get('/api/{id}/poll', 'pollReplies')->name('poll.replies');

    Route::get('/', 'inbox')->name('inbox');
    Route::get('/sent', 'sent')->name('sent');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}', 'show')->name('show');
    Route::post('/{id}/reply', 'reply')->name('reply');
    Route::delete('/{id}', 'destroy')->name('destroy');
});
