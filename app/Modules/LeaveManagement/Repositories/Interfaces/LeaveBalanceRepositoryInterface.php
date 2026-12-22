<?php

namespace App\Modules\LeaveManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface LeaveBalanceRepositoryInterface extends BaseRepositoryInterface
{
    public function getByUserTypeYear(int $userId, int $leaveTypeId, int $year);

    public function incrementUsedDays(int $userId, int $leaveTypeId, int $year, float $days): void;

    public function getBalancesByUser(int $userId);
}