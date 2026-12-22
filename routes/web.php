<?php

use App\Core\Http\ControllerInspectorController;
use App\Core\Http\LanguageController;
use Illuminate\Support\Facades\Route;

// Default redirect to admin
Route::get('/', function () {
    return redirect()->route('adminLayout');
});

// Controller bata function liyara permsiion table ma insert garne route
Route::get('/{controller}/get', [ControllerInspectorController::class, 'getControllerMethods']);

// Language Switcher For Admin Panel
Route::post('/set-language', [LanguageController::class, 'setLanguage'])
    ->name('set.language');
