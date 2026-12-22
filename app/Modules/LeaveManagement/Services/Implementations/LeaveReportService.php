<?php

namespace App\Modules\LeaveManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveRequestRepositoryInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveReportServiceInterface;
use Carbon\Carbon;
use App\Models\User;

class LeaveReportService extends BaseService implements LeaveReportServiceInterface
{
    public function __construct(LeaveRequestRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function monthlyReport(int $year, int $month): array
    {
        $from = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $to = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        return [
            'period' => [
                'year' => $year,
                'month' => $month,
                'from' => $from,
                'to' => $to,
            ],
            'summary' => $this->repository->monthlySummary($from, $to),
            'byLeaveType' => $this->repository->reportByLeaveType($from, $to),
            'byEmployee' => $this->repository->reportByEmployee($from, $to),
        ];
    }

    public function singleUserReport(int $userId, int $year, int $month): array
    {
        $from = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $to = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        return $this->singleUserReportByRange($userId, $from, $to);
    }

    public function singleUserReportByRange(int $userId, string $from, string $to): array
    {
        $user = User::find($userId);

        if (! $user) {
            throw new \Exception('User not found.');
        }

        $report = $this->repository->reportByUser($from, $to, $userId);

        return [
            'period' => [
                'from' => $from,
                'to' => $to,
            ],
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'summary' => $report['summary'],
            'details' => $report['details'],
        ];
    }
}