<?php

namespace App\Modules\CalendarManagement\Providers;

use App\Modules\CalendarManagement\Repositories\Implementations\CalendarEventRepository;
use App\Modules\CalendarManagement\Repositories\Interfaces\CalendarEventRepositoryInterface;
use App\Modules\CalendarManagement\Services\Implementations\CalendarEventService;
use App\Modules\CalendarManagement\Services\Interfaces\CalendarEventServiceInterface;
use Illuminate\Support\ServiceProvider;

class CalendarManagementServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(CalendarEventRepositoryInterface::class, CalendarEventRepository::class);
        $this->app->bind(CalendarEventServiceInterface::class, CalendarEventService::class);

        $this->mergeConfigFrom(__DIR__ . '/../Config/calendarmanagement.php', 'calendarmanagement');
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'calendarmanagement');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
