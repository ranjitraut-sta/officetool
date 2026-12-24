<?php

namespace App\Modules\InternalMessaging\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface MessageRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateInbox(int $userId, int $perPage, array $filters = []);
    public function paginateSent(int $userId, int $perPage, array $filters = []);
    public function findForUser(int $userId, int $messageId);
    public function markAsRead(int $messageId): bool;
    public function countUnread(int $userId): int;
}
