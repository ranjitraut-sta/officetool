<?php

use App\Modules\DashboardManagement\Controllers\DashboardManagementController;
use App\Modules\DashboardManagement\Controllers\ShareController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'check.permission'])->group(function () {
    // ---------------------------DASHBOARD MANAGEMENT ROUTE-----------------------------
    Route::prefix('admin/dashboard')->group(function () {
        Route::get('/', [DashboardManagementController::class, 'AdminLayout'])->name('adminLayout');
    });
});

// Share Tracking
Route::controller(ShareController::class)->group(function () {
    Route::post('/share/generate', 'generateShareLink')->name('share.generate');
    Route::get('/s/{token}', 'trackClick')->name('share.track');
});
