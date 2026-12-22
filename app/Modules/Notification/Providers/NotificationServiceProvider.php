<?php

namespace App\Modules\Notification\Providers;

use App\Modules\Notification\Repositories\Implementations\NotificationRepository;
use App\Modules\Notification\Repositories\Interfaces\NotificationRepositoryInterface;
use App\Modules\Notification\Services\Implementations\NotificationService;
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            NotificationRepositoryInterface::class,
            NotificationRepository::class
        );
        $this->app->bind(
            NotificationServiceInterface::class,
            NotificationService::class
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/notification.php',
            'notification'
        );
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'notification');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
