<?php

namespace App\Modules\TaskManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;
use App\Modules\TaskManagement\Models\Task;
use App\Modules\TaskManagement\Repositories\Interfaces\TaskRepositoryInterface;
use App\Modules\TaskManagement\Services\Interfaces\TaskManagementServiceInterface;
use Illuminate\Support\Facades\DB;

class TaskManagementService extends BaseService implements TaskManagementServiceInterface
{
    protected NotificationServiceInterface $notificationService;

    public function __construct(TaskRepositoryInterface $repository, NotificationServiceInterface $notificationService)
    {
        parent::__construct($repository);
        $this->notificationService = $notificationService;
    }

    public function getMyTasks(int $userId, array $filters, int $perPage)
    {
        return $this->repository->paginateForUser($userId, $perPage, $filters);
    }

    public function getAllTasks(array $filters, int $perPage)
    {
        return $this->repository->paginateAll($perPage, $filters);
    }

    public function createTask(array $data, int $createdBy)
    {
        $task = DB::transaction(function () use ($data, $createdBy) {
            $task = $this->repository->createRecord([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'assigned_to' => (int) $data['assigned_to'],
                'assigned_by' => $createdBy,
                'status' => 'pending',
                'priority' => $data['priority'] ?? 'medium',
                'due_date' => $data['due_date'] ?? null,
                'created_by' => $createdBy,
            ]);

            $this->repository->updateTaskStatus($task->id, 'pending');

            return $task;
        });

        $task = $this->repository->findById($task->id);

        $assignee = $task->assignee;
        if ($assignee) {
            $this->notificationService->notifyUser(
                $assignee->id,
                'task_assigned',
                'New Task Assigned',
                'You have been assigned a new task: ' . $task->title,
                [
                    'task_title' => $task->title,
                    'priority' => $task->priority,
                    'due_date' => $task->due_date ? $task->due_date->format('Y-m-d') : 'No due date',
                    'assigned_by' => auth()->user()?->name ?? 'Admin',
                    'action_by_name' => auth()->user()?->name ?? 'Admin',
                ]
            );
        }

        return $task;
    }

    public function updateTask(int $id, array $data, int $updatedBy)
    {
        $task = $this->repository->findById($id);

        $this->repository->updateRecord([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'assigned_to' => (int) $data['assigned_to'],
            'priority' => $data['priority'] ?? 'medium',
            'due_date' => $data['due_date'] ?? null,
            'updated_by' => $updatedBy,
        ], $id);

        return $this->repository->findById($id);
    }

    public function deleteTask(int $id)
    {
        return $this->repository->deleteRecord($id);
    }

    public function markComplete(int $id, int $userId)
    {
        $task = $this->repository->findById($id);

        if ((int) $task->assigned_to !== $userId) {
            throw new \Exception('You can only complete your own tasks.');
        }

        $this->repository->updateTaskStatus($id, 'completed', $userId);

        return $this->repository->findById($id);
    }

    public function markInProgress(int $id, int $userId)
    {
        $task = $this->repository->findById($id);

        if ((int) $task->assigned_to !== $userId) {
            throw new \Exception('You can only update your own tasks.');
        }

        $this->repository->updateTaskStatus($id, 'in_progress', $userId);

        return $this->repository->findById($id);
    }

    public function cancelTask(int $id, int $userId)
    {
        $task = $this->repository->findById($id);

        if ((int) $task->assigned_to !== $userId && (int) $task->assigned_by !== $userId) {
            throw new \Exception('You cannot cancel this task.');
        }

        $this->repository->updateTaskStatus($id, 'cancelled', $userId);

        return $this->repository->findById($id);
    }

    public function findTask(int $id)
    {
        return $this->repository->findById($id);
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
