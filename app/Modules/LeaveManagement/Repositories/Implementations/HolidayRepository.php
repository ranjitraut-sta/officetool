<?php

namespace App\Modules\LeaveManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\LeaveManagement\Models\Holiday;
use App\Modules\LeaveManagement\Repositories\Interfaces\HolidayRepositoryInterface;
use Carbon\Carbon;

class HolidayRepository extends BaseRepository implements HolidayRepositoryInterface
{
    public function __construct(Holiday $model)
    {
        parent::__construct($model);
    }

    public function getDatesBetween(string $from, string $to): array
    {
        return $this->model
            ->whereBetween('date', [$from, $to])
            ->pluck('date')
            ->map(fn ($date) => Carbon::parse($date)->format('Y-m-d'))
            ->all();
    }
}