<?php

namespace App\Modules\LeaveManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\LeaveManagement\DTOs\LeaveRequestDTO;
use App\Modules\LeaveManagement\Enums\LeaveStatusEnum;
use App\Modules\LeaveManagement\Models\LeaveRequest;
use App\Modules\LeaveManagement\Repositories\Interfaces\HolidayRepositoryInterface;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveBalanceRepositoryInterface;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveRequestRepositoryInterface;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveTypeRepositoryInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveServiceInterface;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class LeaveService extends BaseService implements LeaveServiceInterface
{
    protected LeaveRequestRepositoryInterface $requestRepository;
    protected LeaveTypeRepositoryInterface $typeRepository;
    protected LeaveBalanceRepositoryInterface $balanceRepository;
    protected HolidayRepositoryInterface $holidayRepository;

    public function __construct(
        LeaveRequestRepositoryInterface $requestRepository,
        LeaveTypeRepositoryInterface $typeRepository,
        LeaveBalanceRepositoryInterface $balanceRepository,
        HolidayRepositoryInterface $holidayRepository
    ) {
        parent::__construct($requestRepository);

        $this->requestRepository = $requestRepository;
        $this->typeRepository = $typeRepository;
        $this->balanceRepository = $balanceRepository;
        $this->holidayRepository = $holidayRepository;
    }

    public function applyLeave(LeaveRequestDTO $dto, ?UploadedFile $attachment = null)
    {
        $userId = $this->getCurrentLoginUserId();

        $leave = DB::transaction(function () use ($dto, $attachment, $userId) {
            $type = $this->typeRepository->findOrFailById((int) $dto->leave_type_id);
            $days = $this->validateLeaveRequest($dto);

            $leave = $this->requestRepository->createLeave([
                'user_id' => $userId,
                'leave_type_id' => $type->id,
                'start_date' => $dto->start_date,
                'end_date' => $dto->end_date,
                'start_half_day' => (bool) $dto->start_half_day,
                'end_half_day' => (bool) $dto->end_half_day,
                'days' => $days,
                'reason' => $dto->reason,
                'status' => LeaveStatusEnum::Pending->value,
                'created_by' => $userId,
            ]);

            if ($attachment) {
                $this->storeAttachment($leave, $attachment, $userId);
            }

            $this->requestRepository->addComment($leave->id, $userId, 'Leave request submitted.', 'system');

            return $leave;
        });

        return $this->requestRepository->findWithRelations($leave->id);
    }

    public function updateLeave(int $id, LeaveRequestDTO $dto, ?UploadedFile $attachment = null)
    {
        $userId = $this->getCurrentLoginUserId();

        return DB::transaction(function () use ($id, $dto, $attachment, $userId) {
            $leave = $this->requestRepository->findById($id);

            if (! $leave) {
                throw new \Exception('Leave request not found.');
            }

            if ((int) $leave->user_id !== $userId) {
                throw new \Exception('You can only update your own leave request.');
            }

            if ($leave->status !== LeaveStatusEnum::Pending->value) {
                throw new \Exception('Only pending leave requests can be updated.');
            }

            $days = $this->validateLeaveRequest($dto, $leave);

            $this->requestRepository->updateLeave($id, [
                'leave_type_id' => (int) $dto->leave_type_id,
                'start_date' => $dto->start_date,
                'end_date' => $dto->end_date,
                'start_half_day' => (bool) $dto->start_half_day,
                'end_half_day' => (bool) $dto->end_half_day,
                'days' => $days,
                'reason' => $dto->reason,
                'updated_by' => $userId,
            ]);

            if ($attachment) {
                $this->storeAttachment($leave, $attachment, $userId);
            }

            $this->requestRepository->addComment($id, $userId, 'Leave request updated.', 'system');

            return $this->requestRepository->findWithRelations($id);
        });
    }

    public function cancelLeave(int $id, int $userId): bool
    {
        $leave = $this->requestRepository->findById($id);

        if (! $leave) {
            throw new \Exception('Leave request not found.');
        }

        if ((int) $leave->user_id !== $userId) {
            throw new \Exception('You can only cancel your own leave request.');
        }

        if ($leave->status !== LeaveStatusEnum::Pending->value) {
            throw new \Exception('Only pending leave requests can be cancelled.');
        }

        return DB::transaction(function () use ($id, $userId) {
            $cancelled = $this->requestRepository->cancel($id, $userId);

            if (! $cancelled) {
                throw new \Exception('Unable to cancel leave request.');
            }

            $this->requestRepository->addComment($id, $userId, 'Leave request cancelled by applicant.', 'system');

            return true;
        });
    }

    public function myLeaves(int $userId, array $filters, int $perPage)
    {
        return $this->requestRepository->getMyLeaves($userId, $filters, $perPage);
    }

    public function allLeaves(array $filters, int $perPage)
    {
        return $this->requestRepository->getAllLeaves($filters, $perPage);
    }

    public function findLeave(int $id)
    {
        return $this->requestRepository->findWithRelations($id);
    }

    public function approveLeave(int $id, ?string $comment)
    {
        $approverId = $this->getCurrentLoginUserId();

        return DB::transaction(function () use ($id, $comment, $approverId) {
            $leave = $this->requestRepository->findById($id);

            if (! $leave) {
                throw new \Exception('Leave request not found.');
            }

            if ($leave->status !== LeaveStatusEnum::Pending->value) {
                throw new \Exception('Only pending leave requests can be approved.');
            }

            if ((int) $leave->user_id === $approverId) {
                throw new \Exception('You cannot approve your own leave request.');
            }

            $approved = $this->requestRepository->approve($id, $approverId, $comment);

            if (! $approved) {
                throw new \Exception('Unable to approve leave request.');
            }

            $this->balanceRepository->incrementUsedDays(
                (int) $leave->user_id,
                (int) $leave->leave_type_id,
                (int) Carbon::parse($leave->start_date)->year,
                (float) $leave->days
            );

            $this->requestRepository->addComment(
                $id,
                $approverId,
                $comment ?: 'Leave approved.',
                'approval'
            );

            return $this->requestRepository->findWithRelations($id);
        });
    }

    public function rejectLeave(int $id, string $comment)
    {
        $rejecterId = $this->getCurrentLoginUserId();

        return DB::transaction(function () use ($id, $comment, $rejecterId) {
            $leave = $this->requestRepository->findById($id);

            if (! $leave) {
                throw new \Exception('Leave request not found.');
            }

            if ($leave->status !== LeaveStatusEnum::Pending->value) {
                throw new \Exception('Only pending leave requests can be rejected.');
            }

            if ((int) $leave->user_id === $rejecterId) {
                throw new \Exception('You cannot reject your own leave request.');
            }

            $rejected = $this->requestRepository->reject($id, $rejecterId, $comment);

            if (! $rejected) {
                throw new \Exception('Unable to reject leave request.');
            }

            $this->requestRepository->addComment($id, $rejecterId, $comment, 'rejection');

            return $this->requestRepository->findWithRelations($id);
        });
    }

    public function getLeaveTypes()
    {
        return $this->typeRepository->getActiveTypes();
    }

    private function validateLeaveRequest(LeaveRequestDTO $dto, ?LeaveRequest $ignore = null): float
    {
        $userId = $this->getCurrentLoginUserId();
        $start = Carbon::parse($dto->start_date);
        $end = Carbon::parse($dto->end_date);
        $type = $this->typeRepository->findOrFailById((int) $dto->leave_type_id);

        if ($start->lt(now()->startOfDay())) {
            throw new \Exception('Start date cannot be in the past.');
        }

        if (! $type->isActive()) {
            throw new \Exception('This leave type is not active.');
        }

        if ($type->requires_reason && blank($dto->reason)) {
            throw new \Exception('Reason is required for this leave type.');
        }

        $holidays = $this->holidayRepository->getDatesBetween($start->toDateString(), $end->toDateString());
        $days = $this->calculateWorkingDays(
            $start,
            $end,
            (bool) $dto->start_half_day,
            (bool) $dto->end_half_day,
            $holidays
        );

        if ($days <= 0) {
            throw new \Exception('Selected dates do not include any working days.');
        }

        if ($this->requestRepository->overlapExists($userId, $start->toDateString(), $end->toDateString(), $ignore?->id)) {
            throw new \Exception('This leave period overlaps with an existing pending or approved leave request.');
        }

        if ($type->max_days_per_year !== null && (float) $type->max_days_per_year > 0) {
            $year = (int) $start->year;
            $used = $this->requestRepository->approvedDaysForYear($userId, (int) $type->id, $year);

            if ($used + $days > (float) $type->max_days_per_year) {
                throw new \Exception('This leave type has reached its maximum days per year.');
            }
        }

        return $days;
    }

    private function calculateWorkingDays(Carbon $start, Carbon $end, bool $startHalf, bool $endHalf, array $holidays): float
    {
        $holidays = array_flip($holidays);
        $days = 0.0;

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if ($date->isSaturday() || $date->isSunday()) {
                continue;
            }

            if (isset($holidays[$date->format('Y-m-d')])) {
                continue;
            }

            if ($date->isSameDay($start) && $startHalf) {
                $days += 0.5;
                continue;
            }

            if ($date->isSameDay($end) && $endHalf && ! $start->isSameDay($end)) {
                $days += 0.5;
                continue;
            }

            $days += 1;
        }

        return $days;
    }

    private function storeAttachment(LeaveRequest $leave, UploadedFile $attachment, int $userId): void
    {
        $path = $attachment->store('leave-requests/' . $leave->id, 'public');

        $this->requestRepository->addAttachment($leave->id, [
            'file_path' => $path,
            'original_name' => $attachment->getClientOriginalName(),
            'mime_type' => $attachment->getMimeType(),
            'size' => $attachment->getSize(),
            'uploaded_by' => $userId,
        ]);
    }
}