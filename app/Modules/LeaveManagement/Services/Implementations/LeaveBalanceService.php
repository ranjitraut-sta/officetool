<?php

namespace App\Modules\LeaveManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveBalanceRepositoryInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveBalanceServiceInterface;

class LeaveBalanceService extends BaseService implements LeaveBalanceServiceInterface
{
    public function __construct(LeaveBalanceRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function incrementUsedDays(int $userId, int $leaveTypeId, int $year, float $days): void
    {
        $this->repository->incrementUsedDays($userId, $leaveTypeId, $year, $days);
    }

    public function getBalancesByUser(int $userId)
    {
        return $this->repository->getBalancesByUser($userId);
    }
}