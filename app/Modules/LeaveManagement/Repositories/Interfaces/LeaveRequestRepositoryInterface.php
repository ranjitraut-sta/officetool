<?php

namespace App\Modules\LeaveManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface LeaveRequestRepositoryInterface extends BaseRepositoryInterface
{
    public function createLeave(array $data);

    public function updateLeave(int $id, array $data);

    public function cancel(int $id, int $userId): bool;

    public function approve(int $id, int $approvedBy, ?string $comment): bool;

    public function reject(int $id, int $rejectedBy, string $comment): bool;

    public function getMyLeaves(int $userId, array $filters, int $perPage);

    public function getAllLeaves(array $filters, int $perPage);

    public function findWithRelations(int $id);

    public function overlapExists(int $userId, string $startDate, string $endDate, ?int $ignoreId = null): bool;

    public function approvedDaysForYear(int $userId, int $leaveTypeId, int $year): float;

    public function addComment(int $leaveRequestId, ?int $userId, string $comment, string $type): void;

    public function addAttachment(int $leaveRequestId, array $data): void;

    public function getAttachments(int $leaveRequestId);

    public function getComments(int $leaveRequestId);

    public function monthlySummary(string $from, string $to): array;

    public function reportByLeaveType(string $from, string $to);

    public function reportByEmployee(string $from, string $to);

    public function reportByUser(string $from, string $to, int $userId): array;
}