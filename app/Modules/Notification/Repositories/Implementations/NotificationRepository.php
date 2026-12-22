<?php

namespace App\Modules\Notification\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\Notification\Models\Notification;
use App\Modules\Notification\Repositories\Interfaces\NotificationRepositoryInterface;

class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface
{
    public function __construct(Notification $model)
    {
        parent::__construct($model);
    }

    public function paginateForUser(int $userId, int $perPage, array $filters = [])
    {
        $query = $this->model->newQuery()->where('user_id', $userId)->latest();

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->paginate($perPage);
    }

    public function countUnread(int $userId): int
    {
        return $this->model->where('user_id', $userId)->whereNull('read_at')->count();
    }

    public function markAsRead(int $id, int $userId): bool
    {
        $notification = $this->model->where('id', $id)->where('user_id', $userId)->first();

        if (! $notification) {
            return false;
        }

        return $notification->update(['read_at' => now()]);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->model->where('user_id', $userId)->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function deleteNotification(int $id, int $userId): bool
    {
        $notification = $this->model->where('id', $id)->where('user_id', $userId)->first();

        if (! $notification) {
            return false;
        }

        return $notification->delete();
    }
}
