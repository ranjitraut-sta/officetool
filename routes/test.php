<?php

use Illuminate\Support\Facades\Route;
use App\Jobs\TestJob;

Route::get('/test-queue', function() {
    TestJob::dispatch();
    return 'Job dispatched! Check queue with: php artisan queue:work';
});