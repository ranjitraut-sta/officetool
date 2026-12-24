<?php

namespace App\Modules\DashboardManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface DashboardManagementServiceInterface extends BaseServiceInterface
{
    public function getAdminUserStats();
    public function getLeaveStats();
    public function getTaskStats();
    public function getMessageStats();
    public function getCalendarStats();
    public function getQrStats();
    public function getAllDashboardStats();
}
