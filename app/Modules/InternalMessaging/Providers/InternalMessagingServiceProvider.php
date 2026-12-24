<?php

namespace App\Modules\InternalMessaging\Providers;

use App\Modules\InternalMessaging\Repositories\Implementations\MessageRepository;
use App\Modules\InternalMessaging\Repositories\Interfaces\MessageRepositoryInterface;
use App\Modules\InternalMessaging\Services\Implementations\MessagingService;
use App\Modules\InternalMessaging\Services\Interfaces\MessagingServiceInterface;
use Illuminate\Support\ServiceProvider;

class InternalMessagingServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(MessageRepositoryInterface::class, MessageRepository::class);
        $this->app->bind(MessagingServiceInterface::class, MessagingService::class);

        $this->mergeConfigFrom(__DIR__ . '/../Config/internalmessaging.php', 'internalmessaging');
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'internalmessaging');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
