<?php

namespace App\Modules\InternalMessaging\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\InternalMessaging\Models\Message;
use App\Modules\InternalMessaging\Repositories\Interfaces\MessageRepositoryInterface;

class MessageRepository extends BaseRepository implements MessageRepositoryInterface
{
    public function __construct(Message $model)
    {
        parent::__construct($model);
    }

    public function paginateInbox(int $userId, int $perPage, array $filters = [])
    {
        $query = $this->model->with(['sender', 'receiver'])->inbox($userId);

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('subject', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('body', 'like', '%' . $filters['search'] . '%');
            });
        }
        if (!empty($filters['status']) && $filters['status'] === 'unread') {
            $query->unread();
        }

        return $query->latest()->paginate($perPage);
    }

    public function paginateSent(int $userId, int $perPage, array $filters = [])
    {
        $query = $this->model->with(['sender', 'receiver'])->sent($userId);

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('subject', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('body', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function findForUser(int $userId, int $messageId)
    {
        return $this->model->with(['sender', 'receiver', 'replies.sender'])->where(function ($q) use ($userId) {
            $q->where('receiver_id', $userId)->orWhere('sender_id', $userId);
        })->findOrFail($messageId);
    }

    public function markAsRead(int $messageId): bool
    {
        $message = $this->model->find($messageId);

        if (! $message) {
            return false;
        }

        return $message->update(['read_at' => now()]);
    }

    public function countUnread(int $userId): int
    {
        return $this->model->where('receiver_id', $userId)->whereNull('read_at')->count();
    }
}
