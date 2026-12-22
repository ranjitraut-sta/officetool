<?php

namespace App\Console\Commands;

use App\Jobs\TestJob;
use Illuminate\Console\Command;

class DispatchTestJob extends Command
{
    protected $signature = 'queue:test';
    protected $description = 'Dispatch a test job to queue';

    public function handle()
    {
        TestJob::dispatch()->onQueue('notifications');
        $this->info('Test job dispatched to notifications queue!');
        $this->info('Run: php artisan queue:work --queue=notifications');
        
        return 0;
    }
}