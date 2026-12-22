<?php

use App\Modules\Setting\Controllers\GeneralSettingController;
use App\Modules\Setting\Controllers\SMTPConfigureController;
use App\Modules\Setting\Controllers\ThemeSettingController;
use Illuminate\Support\Facades\Route;




Route::middleware(['web', 'auth'])->prefix('admin')->group(function () {

    // ---------------------------SMTP CONFIGURE SECTION ROUTE-----------------------------
    Route::prefix('smtp')->as('smtp.')->controller(SMTPConfigureController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('store', 'store')->name('store');
    });

        // ---------------------------Setting-----------------------------
    Route::prefix('setting')->as('setting.')->controller(GeneralSettingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('update/{id}', 'update')->name('update');
    });
    // ---------------------------Setting-----------------------------
    Route::prefix('setting')->as('features.')->controller(GeneralSettingController::class)->group(function () {
        Route::get('/features', 'features')->name('index');
        Route::post('/features/store', 'storeFeatures')->name('store');
    });


    // ---------------------------Theme Setting-----------------------------
    Route::prefix('themee/setting')->as('theme-settings.')->controller(ThemeSettingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('store', 'store')->name('store');
    });
});
