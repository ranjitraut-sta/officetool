<?php

namespace App\Modules\Setting\Providers;

use App\Modules\Setting\Repositories\Implementations\SettingRepository;
use App\Modules\Setting\Repositories\Implementations\SMTPConfigureRepository;
use App\Modules\Setting\Repositories\Interfaces\SettingRepositoryInterface;
use App\Modules\Setting\Repositories\Interfaces\SMTPConfigureRepositoryInterface;
use App\Modules\Setting\Services\Implementations\SettingService;
use App\Modules\Setting\Services\Implementations\SMTPConfigureService;
use App\Modules\Setting\Services\Interfaces\SettingServiceInterface;
use App\Modules\Setting\Services\Interfaces\SMTPConfigureServiceInterface;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Service bindings will be added here
        $this->mergeConfigFrom(__DIR__ . '/../Config/setting.php', 'setting');

        $this->app->bind(SMTPConfigureServiceInterface::class, SMTPConfigureService::class);
        $this->app->bind(SMTPConfigureRepositoryInterface::class, SMTPConfigureRepository::class);

        $this->app->bind(SettingServiceInterface::class, SettingService::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);

    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'setting');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
