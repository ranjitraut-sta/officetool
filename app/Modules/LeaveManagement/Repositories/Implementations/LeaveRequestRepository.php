<?php

namespace App\Modules\LeaveManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\LeaveManagement\Enums\LeaveStatusEnum;
use App\Modules\LeaveManagement\Models\LeaveComment;
use App\Modules\LeaveManagement\Models\LeaveRequest;
use App\Modules\LeaveManagement\Models\LeaveRequestAttachment;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveRequestRepositoryInterface;
use Illuminate\Support\Facades\DB;

class LeaveRequestRepository extends BaseRepository implements LeaveRequestRepositoryInterface
{
    public function __construct(LeaveRequest $model)
    {
        parent::__construct($model);
    }

    public function createLeave(array $data)
    {
        return $this->createRecord($data);
    }

    public function updateLeave(int $id, array $data)
    {
        return $this->updateRecord($id, $data);
    }

    public function cancel(int $id, int $userId): bool
    {
        return $this->model
            ->where('id', $id)
            ->where('user_id', $userId)
            ->where('status', LeaveStatusEnum::Pending->value)
            ->update(['status' => LeaveStatusEnum::Cancelled->value]) > 0;
    }

    public function approve(int $id, int $approvedBy, ?string $comment): bool
    {
        return $this->model
            ->where('id', $id)
            ->where('status', LeaveStatusEnum::Pending->value)
            ->update([
                'status' => LeaveStatusEnum::Approved->value,
                'approved_by' => $approvedBy,
                'approved_at' => now(),
                'updated_by' => $approvedBy,
            ]) > 0;
    }

    public function reject(int $id, int $rejectedBy, string $comment): bool
    {
        return $this->model
            ->where('id', $id)
            ->where('status', LeaveStatusEnum::Pending->value)
            ->update([
                'status' => LeaveStatusEnum::Rejected->value,
                'rejected_by' => $rejectedBy,
                'rejected_at' => now(),
                'rejection_comment' => $comment,
                'updated_by' => $rejectedBy,
            ]) > 0;
    }

    public function getMyLeaves(int $userId, array $filters, int $perPage)
    {
        $query = $this->newBaseQuery();
        $query->where('leave_requests.user_id', $userId);

        $this->applyFilters($query, $filters);

        return $query->orderByDesc('leave_requests.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getAllLeaves(array $filters, int $perPage)
    {
        $query = $this->newBaseQuery();

        if (!empty($filters['user_id'])) {
            $query->where('leave_requests.user_id', $filters['user_id']);
        }

        $this->applyFilters($query, $filters);

        return $query->orderByDesc('leave_requests.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findWithRelations(int $id)
    {
        return $this->model->with([
            'user',
            'leaveType',
            'approver',
            'rejecter',
            'attachments',
            'comments.user',
        ])->findOrFail($id);
    }

    public function overlapExists(int $userId, string $startDate, string $endDate, ?int $ignoreId = null): bool
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereIn('status', [
                LeaveStatusEnum::Pending->value,
                LeaveStatusEnum::Approved->value,
            ])
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }

    public function approvedDaysForYear(int $userId, int $leaveTypeId, int $year): float
    {
        return (float) DB::table('leave_requests')
            ->where('user_id', $userId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', LeaveStatusEnum::Approved->value)
            ->whereYear('start_date', $year)
            ->sum('days');
    }

    public function addComment(int $leaveRequestId, ?int $userId, string $comment, string $type): void
    {
        LeaveComment::create([
            'leave_request_id' => $leaveRequestId,
            'user_id' => $userId,
            'comment' => $comment,
            'type' => $type,
        ]);
    }

    public function addAttachment(int $leaveRequestId, array $data): void
    {
        LeaveRequestAttachment::create(array_merge($data, ['leave_request_id' => $leaveRequestId]));
    }

    public function getAttachments(int $leaveRequestId)
    {
        return LeaveRequestAttachment::where('leave_request_id', $leaveRequestId)
            ->orderBy('id')
            ->get();
    }

    public function getComments(int $leaveRequestId)
    {
        return LeaveComment::with('user')
            ->where('leave_request_id', $leaveRequestId)
            ->orderBy('id')
            ->get();
    }

    public function monthlySummary(string $from, string $to): array
    {
        $rows = DB::table('leave_requests')
            ->select('status')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN days ELSE 0 END) as approved_days")
            ->whereBetween('start_date', [$from, $to])
            ->groupBy('status')
            ->get();

        $summary = [
            'total' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
            'cancelled' => 0,
            'approved_days' => 0,
        ];

        foreach ($rows as $row) {
            $summary['total'] += (int) $row->count;

            if (array_key_exists($row->status, $summary)) {
                $summary[$row->status] = (int) $row->count;
            }

            if ($row->status === LeaveStatusEnum::Approved->value) {
                $summary['approved_days'] = (float) $row->approved_days;
            }
        }

        return $summary;
    }

    public function reportByLeaveType(string $from, string $to)
    {
        return DB::table('leave_requests')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->select('leave_types.id as leave_type_id', 'leave_types.name as leave_type_name')
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'approved' THEN 1 ELSE 0 END) as approved_count")
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'pending' THEN 1 ELSE 0 END) as pending_count")
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'rejected' THEN 1 ELSE 0 END) as rejected_count")
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'approved' THEN leave_requests.days ELSE 0 END) as approved_days")
            ->selectRaw('SUM(leave_requests.days) as total_days')
            ->whereBetween('start_date', [$from, $to])
            ->groupBy('leave_types.id', 'leave_types.name')
            ->orderByDesc('approved_days')
            ->get();
    }

    public function reportByEmployee(string $from, string $to)
    {
        return DB::table('leave_requests')
            ->join('users', 'users.id', '=', 'leave_requests.user_id')
            ->select('users.id as user_id', 'users.name as user_name', 'users.email as user_email')
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'approved' THEN 1 ELSE 0 END) as approved_count")
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'pending' THEN 1 ELSE 0 END) as pending_count")
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'rejected' THEN 1 ELSE 0 END) as rejected_count")
            ->selectRaw("SUM(CASE WHEN leave_requests.status = 'approved' THEN leave_requests.days ELSE 0 END) as approved_days")
            ->selectRaw('SUM(leave_requests.days) as total_days')
            ->whereBetween('start_date', [$from, $to])
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('approved_days')
            ->get();
    }

    public function reportByUser(string $from, string $to, int $userId): array
    {
        $summary = DB::table('leave_requests')
            ->where('user_id', $userId)
            ->whereBetween('start_date', [$from, $to])
            ->selectRaw('COUNT(*) as total_requests')
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count")
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count")
            ->selectRaw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_count")
            ->selectRaw("SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count")
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN days ELSE 0 END) as approved_days")
            ->selectRaw('SUM(days) as total_days')
            ->first();

        $details = $this->model->with([
            'leaveType',
            'approver',
            'rejecter',
            'comments.user',
            'attachments',
        ])
            ->where('user_id', $userId)
            ->whereBetween('start_date', [$from, $to])
            ->orderBy('start_date')
            ->get();

        return [
            'summary' => [
                'total_requests' => (int) ($summary->total_requests ?? 0),
                'approved_count' => (int) ($summary->approved_count ?? 0),
                'pending_count' => (int) ($summary->pending_count ?? 0),
                'rejected_count' => (int) ($summary->rejected_count ?? 0),
                'cancelled_count' => (int) ($summary->cancelled_count ?? 0),
                'approved_days' => (float) ($summary->approved_days ?? 0),
                'total_days' => (float) ($summary->total_days ?? 0),
            ],
            'details' => $details,
        ];
    }

    private function newBaseQuery()
    {
        return $this->model->newQuery()
            ->leftJoin('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->leftJoin('users', 'users.id', '=', 'leave_requests.user_id')
            ->select([
                'leave_requests.*',
                'leave_types.name as leave_type_name',
                'users.name as user_name',
                'users.email as user_email',
            ]);
    }

    private function applyFilters($query, array $filters): void
    {
        if (!empty($filters['status'])) {
            $query->where('leave_requests.status', $filters['status']);
        }

        if (!empty($filters['leave_type_id'])) {
            $query->where('leave_requests.leave_type_id', $filters['leave_type_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('leave_requests.reason', 'like', "%{$search}%")
                    ->orWhereHas('leaveType', function ($typeQuery) use ($search) {
                        $typeQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('leave_requests.start_date', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('leave_requests.end_date', '<=', $filters['to_date']);
        }
    }
}