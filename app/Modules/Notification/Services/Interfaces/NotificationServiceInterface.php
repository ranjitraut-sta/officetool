<?php

namespace App\Modules\Notification\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface NotificationServiceInterface extends BaseServiceInterface
{
    public function notify(array $users, string $type, string $title, string $message, array $data = []);

    public function notifyUser(int $userId, string $type, string $title, string $message, array $data = []);

    public function sendLeaveAppliedNotification(int $userId, array $leaveData);

    public function sendLeaveApprovedNotification(int $userId, array $leaveData);

    public function sendLeaveRejectedNotification(int $userId, array $leaveData);

    public function sendLeaveCancelledNotification(int $userId, array $leaveData);

    public function paginateForUser(int $userId, int $perPage, array $filters = []);

    public function countUnread(int $userId): int;

    public function markAsRead(int $id, int $userId): bool;

    public function markAllAsRead(int $userId): int;

    public function deleteNotification(int $id, int $userId): bool;
}
