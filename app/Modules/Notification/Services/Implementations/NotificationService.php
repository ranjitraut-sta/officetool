<?php

namespace App\Modules\Notification\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\Notification\Events\NotificationSent;
use App\Modules\Notification\Models\Notification;
use App\Modules\Notification\Repositories\Interfaces\NotificationRepositoryInterface;
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;

class NotificationService extends BaseService implements NotificationServiceInterface
{
    public function __construct(NotificationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function notify(array $users, string $type, string $title, string $message, array $data = [])
    {
        foreach ($users as $user) {
            $this->notifyUser($user->id, $type, $title, $message, $data);
        }
    }

    public function notifyUser(int $userId, string $type, string $title, string $message, array $data = [])
    {
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);

        event(new NotificationSent($userId, $type, $title, $message, $data));

        return $notification;
    }

    public function paginateForUser(int $userId, int $perPage, array $filters = [])
    {
        return $this->repository->paginateForUser($userId, $perPage, $filters);
    }

    public function countUnread(int $userId): int
    {
        return $this->repository->countUnread($userId);
    }

    public function markAsRead(int $id, int $userId): bool
    {
        return $this->repository->markAsRead($id, $userId);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->repository->markAllAsRead($userId);
    }

    public function deleteNotification(int $id, int $userId): bool
    {
        return $this->repository->deleteNotification($id, $userId);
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
