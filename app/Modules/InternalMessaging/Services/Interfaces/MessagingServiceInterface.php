<?php

namespace App\Modules\InternalMessaging\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface MessagingServiceInterface extends BaseServiceInterface
{
    public function getInbox(int $userId, array $filters, int $perPage);
    public function getSent(int $userId, array $filters, int $perPage);
    public function sendMessage(int $senderId, int $receiverId, string $subject, string $body, ?int $parentId = null);
    public function getMessage(int $userId, int $messageId);
    public function markAsRead(int $messageId, int $userId);
    public function deleteMessage(int $messageId, int $userId);
    public function countUnread(int $userId): int;
}
