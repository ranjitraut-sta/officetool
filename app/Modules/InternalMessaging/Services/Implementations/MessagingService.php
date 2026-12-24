<?php

namespace App\Modules\InternalMessaging\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\InternalMessaging\Models\Message;
use App\Modules\InternalMessaging\Repositories\Interfaces\MessageRepositoryInterface;
use App\Modules\InternalMessaging\Services\Interfaces\MessagingServiceInterface;
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;
use Illuminate\Support\Facades\DB;

class MessagingService extends BaseService implements MessagingServiceInterface
{
    protected NotificationServiceInterface $notificationService;

    public function __construct(MessageRepositoryInterface $repository, NotificationServiceInterface $notificationService)
    {
        parent::__construct($repository);
        $this->notificationService = $notificationService;
    }

    public function getInbox(int $userId, array $filters, int $perPage)
    {
        return $this->repository->paginateInbox($userId, $perPage, $filters);
    }

    public function getSent(int $userId, array $filters, int $perPage)
    {
        return $this->repository->paginateSent($userId, $perPage, $filters);
    }

    public function sendMessage(int $senderId, int $receiverId, string $subject, string $body, ?int $parentId = null)
    {
        return DB::transaction(function () use ($senderId, $receiverId, $subject, $body, $parentId) {
            $message = $this->repository->createRecord([
                'sender_id' => $senderId,
                'receiver_id' => $receiverId,
                'subject' => $subject,
                'body' => $body,
                'parent_id' => $parentId,
            ]);

            if ($parentId === null) {
                $sender = \App\Models\User::find($senderId);
                $this->notificationService->notifyUser(
                    $receiverId,
                    'message_received',
                    'New Message Received',
                    'You have received a new message from ' . ($sender->name ?? 'Someone') . '.',
                    [
                        'subject' => $subject,
                        'sender_name' => $sender->name ?? 'Someone',
                        'action_by_name' => $sender->name ?? 'Someone',
                    ]
                );
            }

            return $message;
        });
    }

    public function getMessage(int $userId, int $messageId)
    {
        $message = $this->repository->findForUser($userId, $messageId);

        if ((int) $message->receiver_id === $userId && ! $message->isRead()) {
            $this->repository->markAsRead($messageId);
        }

        return $message;
    }

    public function markAsRead(int $messageId, int $userId)
    {
        $message = $this->repository->findForUser($userId, $messageId);

        if ((int) $message->receiver_id === $userId) {
            return $this->repository->markAsRead($messageId);
        }

        return false;
    }

    public function deleteMessage(int $messageId, int $userId)
    {
        $message = $this->repository->findForUser($userId, $messageId);

        if ((int) $message->sender_id === $userId || (int) $message->receiver_id === $userId) {
            return $this->repository->deleteRecord($messageId);
        }

        throw new \Exception('You cannot delete this message.');
    }

    public function countUnread(int $userId): int
    {
        return $this->repository->countUnread($userId);
    }

    public function createRecord($data)
    {
        return $this->repository->createRecord($data);
    }

    public function findById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function updateRecord($data, int $id)
    {
        return $this->repository->updateRecord($id, $data);
    }

    public function deleteRecord(int $id)
    {
        return $this->repository->deleteRecord($id);
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getCurrentLoginUserId()
    {
        return auth()->user()?->id;
    }
}
