<?php

namespace App\Modules\QrGenerator\Providers;

use App\Modules\QrGenerator\Repositories\Implementations\QrRecordRepository;
use App\Modules\QrGenerator\Repositories\Interfaces\QrRecordRepositoryInterface;
use App\Modules\QrGenerator\Services\Implementations\QrGeneratorService;
use App\Modules\QrGenerator\Services\Interfaces\QrGeneratorServiceInterface;
use Illuminate\Support\ServiceProvider;

class QrGeneratorServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(QrRecordRepositoryInterface::class, QrRecordRepository::class);
        $this->app->bind(QrGeneratorServiceInterface::class, QrGeneratorService::class);

        $this->mergeConfigFrom(__DIR__ . '/../Config/qrgenerator.php', 'qrgenerator');
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'qrgenerator');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        // Publish assets
        $this->publishes([
            __DIR__.'/../Resources/assets' => public_path('modules/qrgenerator'),
        ], 'qrgenerator-assets');
    }
}
