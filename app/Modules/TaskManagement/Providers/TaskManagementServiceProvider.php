<?php

namespace App\Modules\TaskManagement\Providers;

use App\Modules\TaskManagement\Repositories\Implementations\TaskRepository;
use App\Modules\TaskManagement\Repositories\Interfaces\TaskRepositoryInterface;
use App\Modules\TaskManagement\Services\Implementations\TaskManagementService;
use App\Modules\TaskManagement\Services\Interfaces\TaskManagementServiceInterface;
use Illuminate\Support\ServiceProvider;

class TaskManagementServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
        $this->app->bind(TaskManagementServiceInterface::class, TaskManagementService::class);

        $this->mergeConfigFrom(__DIR__ . '/../Config/taskmanagement.php', 'taskmanagement');
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'taskmanagement');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
