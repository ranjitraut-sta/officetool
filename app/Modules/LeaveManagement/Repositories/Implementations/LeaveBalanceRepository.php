<?php

namespace App\Modules\LeaveManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\LeaveManagement\Models\LeaveBalance;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveBalanceRepositoryInterface;

class LeaveBalanceRepository extends BaseRepository implements LeaveBalanceRepositoryInterface
{
    public function __construct(LeaveBalance $model)
    {
        parent::__construct($model);
    }

    public function getByUserTypeYear(int $userId, int $leaveTypeId, int $year)
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->first();
    }

    public function incrementUsedDays(int $userId, int $leaveTypeId, int $year, float $days): void
    {
        $balance = $this->model->firstOrCreate(
            ['user_id' => $userId, 'leave_type_id' => $leaveTypeId, 'year' => $year],
            ['allocated_days' => 0, 'used_days' => 0, 'adjusted_days' => 0]
        );

        $balance->used_days = (float) $balance->used_days + $days;
        $balance->save();
    }

    public function getBalancesByUser(int $userId)
    {
        return $this->model
            ->with('leaveType')
            ->where('user_id', $userId)
            ->orderBy('leave_type_id')
            ->get();
    }
}