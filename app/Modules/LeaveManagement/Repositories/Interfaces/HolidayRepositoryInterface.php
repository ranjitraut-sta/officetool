<?php

namespace App\Modules\LeaveManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface HolidayRepositoryInterface extends BaseRepositoryInterface
{
    public function getDatesBetween(string $from, string $to): array;
}