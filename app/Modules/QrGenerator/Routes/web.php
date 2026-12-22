<?php

use App\Modules\QrGenerator\Controllers\QrGeneratorController;
use Illuminate\Support\Facades\Route;

Route::get('/qr/{qrCode}/scan', [QrGeneratorController::class, 'scan'])
    ->name('qrgenerator.scan');

Route::middleware(['web', 'auth'])->prefix('admin')->group(function () {
    Route::get('/qr', [QrGeneratorController::class, 'index'])
        ->name('qrgenerator.index');
    Route::post('/qr', [QrGeneratorController::class, 'store'])
        ->name('qrgenerator.store');
    Route::put('/qr/{qrCode}', [QrGeneratorController::class, 'update'])
        ->name('qrgenerator.update');
    Route::delete('/qr/{qrCode}', [QrGeneratorController::class, 'destroy'])
        ->name('qrgenerator.destroy');
    Route::get('/qr/{qrCode}/logs', [QrGeneratorController::class, 'logs'])
        ->name('qrgenerator.logs');
    Route::post('/qr/{qrCode}/toggle', [QrGeneratorController::class, 'toggle'])
        ->name('qrgenerator.toggle');
    Route::delete('/qr/{qrCode}/logs/{logId}', [QrGeneratorController::class, 'deleteLog'])
        ->name('qrgenerator.logs.delete');
    Route::delete('/qr/{qrCode}/logs', [QrGeneratorController::class, 'deleteLogs'])
        ->name('qrgenerator.logs.delete-selected');
});
