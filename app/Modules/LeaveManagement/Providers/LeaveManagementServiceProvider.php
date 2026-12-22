<?php

namespace App\Modules\LeaveManagement\Providers;

use App\Modules\LeaveManagement\Repositories\Implementations\HolidayRepository;
use App\Modules\LeaveManagement\Repositories\Implementations\LeaveBalanceRepository;
use App\Modules\LeaveManagement\Repositories\Implementations\LeaveRequestRepository;
use App\Modules\LeaveManagement\Repositories\Implementations\LeaveTypeRepository;
use App\Modules\LeaveManagement\Repositories\Interfaces\HolidayRepositoryInterface;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveBalanceRepositoryInterface;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveRequestRepositoryInterface;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveTypeRepositoryInterface;
use App\Modules\LeaveManagement\Services\Implementations\LeaveBalanceService;
use App\Modules\LeaveManagement\Services\Implementations\LeaveReportService;
use App\Modules\LeaveManagement\Services\Implementations\LeaveService;
use App\Modules\LeaveManagement\Services\Implementations\LeaveTypeService;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveBalanceServiceInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveReportServiceInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveServiceInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveTypeServiceInterface;
use Illuminate\Support\ServiceProvider;

class LeaveManagementServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(LeaveRequestRepositoryInterface::class, LeaveRequestRepository::class);
        $this->app->bind(LeaveTypeRepositoryInterface::class, LeaveTypeRepository::class);
        $this->app->bind(LeaveBalanceRepositoryInterface::class, LeaveBalanceRepository::class);
        $this->app->bind(HolidayRepositoryInterface::class, HolidayRepository::class);

        $this->app->bind(LeaveServiceInterface::class, LeaveService::class);
        $this->app->bind(LeaveReportServiceInterface::class, LeaveReportService::class);
        $this->app->bind(LeaveTypeServiceInterface::class, LeaveTypeService::class);
        $this->app->bind(LeaveBalanceServiceInterface::class, LeaveBalanceService::class);

        $this->mergeConfigFrom(__DIR__ . '/../Config/leavemanagement.php', 'leavemanagement');
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'leavemanagement');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        $this->publishes([
            __DIR__ . '/../Resources/assets' => public_path('modules/leavemanagement'),
        ], 'leavemanagement-assets');
    }
}