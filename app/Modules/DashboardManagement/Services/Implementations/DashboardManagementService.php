<?php

namespace App\Modules\DashboardManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\DashboardManagement\Repositories\Interfaces\DashboardManagementRepositoryInterface;
use App\Modules\DashboardManagement\Services\Interfaces\DashboardManagementServiceInterface;

class DashboardManagementService extends BaseService implements DashboardManagementServiceInterface
{

    public function __construct(DashboardManagementRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getAdminUserStats()
    {
        return $this->repository->getAdminUserStats();
    }

    public function getLeaveStats()
    {
        return $this->repository->getLeaveStats();
    }

    public function getTaskStats()
    {
        return $this->repository->getTaskStats();
    }

    public function getMessageStats()
    {
        return $this->repository->getMessageStats();
    }

    public function getCalendarStats()
    {
        return $this->repository->getCalendarStats();
    }

    public function getQrStats()
    {
        return $this->repository->getQrStats();
    }

    public function getAllDashboardStats()
    {
        return [
            'userReport' => $this->getAdminUserStats(),
            'leaveStats' => $this->getLeaveStats(),
            'taskStats' => $this->getTaskStats(),
            'messageStats' => $this->getMessageStats(),
            'calendarStats' => $this->getCalendarStats(),
            'qrStats' => $this->getQrStats(),
        ];
    }
}
