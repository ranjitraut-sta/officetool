<?php

namespace App\Modules\LeaveManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface LeaveReportServiceInterface extends BaseServiceInterface
{
    public function monthlyReport(int $year, int $month): array;

    public function singleUserReport(int $userId, int $year, int $month): array;

    public function singleUserReportByRange(int $userId, string $from, string $to): array;
}