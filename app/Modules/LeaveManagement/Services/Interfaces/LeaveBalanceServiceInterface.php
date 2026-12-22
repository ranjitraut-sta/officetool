<?php

namespace App\Modules\LeaveManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface LeaveBalanceServiceInterface extends BaseServiceInterface
{
    public function incrementUsedDays(int $userId, int $leaveTypeId, int $year, float $days): void;

    public function getBalancesByUser(int $userId);
}