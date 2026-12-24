<?php

namespace App\Modules\DashboardManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface DashboardManagementRepositoryInterface extends BaseRepositoryInterface
{
    public function getAdminUserStats();
    public function getLeaveStats();
    public function getTaskStats();
    public function getMessageStats();
    public function getCalendarStats();
    public function getQrStats();
}
