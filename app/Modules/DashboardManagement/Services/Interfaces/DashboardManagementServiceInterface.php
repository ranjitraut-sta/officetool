<?php

namespace App\Modules\DashboardManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface DashboardManagementServiceInterface extends BaseServiceInterface
{
    public function getAdminUserStats();
}
