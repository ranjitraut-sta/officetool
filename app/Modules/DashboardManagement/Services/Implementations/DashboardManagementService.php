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
}
