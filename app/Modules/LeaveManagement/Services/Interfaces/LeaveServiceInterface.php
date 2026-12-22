<?php

namespace App\Modules\LeaveManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;
use App\Modules\LeaveManagement\DTOs\LeaveRequestDTO;
use Illuminate\Http\UploadedFile;

interface LeaveServiceInterface extends BaseServiceInterface
{
    public function applyLeave(LeaveRequestDTO $dto, ?UploadedFile $attachment = null);

    public function updateLeave(int $id, LeaveRequestDTO $dto, ?UploadedFile $attachment = null);

    public function cancelLeave(int $id, int $userId): bool;

    public function myLeaves(int $userId, array $filters, int $perPage);

    public function allLeaves(array $filters, int $perPage);

    public function findLeave(int $id);

    public function approveLeave(int $id, ?string $comment);

    public function rejectLeave(int $id, string $comment);

    public function getLeaveTypes();
}
