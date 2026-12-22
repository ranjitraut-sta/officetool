<?php

namespace App\Modules\Notification\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface NotificationRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateForUser(int $userId, int $perPage, array $filters = []);
    public function countUnread(int $userId): int;
    public function markAsRead(int $id, int $userId): bool;
    public function markAllAsRead(int $userId): int;
    public function deleteNotification(int $id, int $userId): bool;
}
