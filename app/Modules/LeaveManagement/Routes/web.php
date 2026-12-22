<?php

use App\Modules\LeaveManagement\Controllers\AdminLeaveController;
use App\Modules\LeaveManagement\Controllers\LeaveReportController;
use App\Modules\LeaveManagement\Controllers\MainLeaveController;
use Illuminate\Support\Facades\Route;



Route::middleware(['web', 'auth', 'check.permission'])->group(function () {
    Route::prefix('leave')->name('leave.')->controller(MainLeaveController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('apply', 'create')->name('create');
        Route::post('apply', 'store')->name('store');
        Route::get('{id}/edit', 'edit')->name('edit');
        Route::get('{id}', 'show')->name('show');
        Route::put('{id}', 'update')->name('update');
        Route::delete('{id}/cancel', 'cancel')->name('cancel');
    });

    Route::prefix('admin/leave')->name('admin.leave.')->controller(AdminLeaveController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{id}', 'show')->name('show');
        Route::post('{id}/approve', 'approve')->name('approve');
        Route::post('{id}/reject', 'reject')->name('reject');
    });

    Route::prefix('admin/leave-report')->name('admin.leave-report.')->controller(LeaveReportController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('users', 'users')->name('users');
        Route::get('user/{userId}', 'singleUser')->name('singleUser');
    });
});
