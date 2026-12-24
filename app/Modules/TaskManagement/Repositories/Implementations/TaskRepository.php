<?php

namespace App\Modules\TaskManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\TaskManagement\Models\Task;
use App\Modules\TaskManagement\Repositories\Interfaces\TaskRepositoryInterface;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    public function paginateForUser(int $userId, int $perPage, array $filters = [])
    {
        $query = $this->model->with(['assignee', 'assigner'])->where('assigned_to', $userId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        return $query->latest()->paginate($perPage);
    }

    public function paginateAll(int $perPage, array $filters = [])
    {
        $query = $this->model->with(['assignee', 'assigner']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }
        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        return $query->latest()->paginate($perPage);
    }

    public function findByUser(int $userId, int $taskId)
    {
        return $this->model->with(['assignee', 'assigner'])->where('assigned_to', $userId)->findOrFail($taskId);
    }

    public function updateTaskStatus(int $taskId, string $status, ?int $userId = null): bool
    {
        $task = $this->model->findOrFail($taskId);

        if ($userId !== null && (int) $task->assigned_to !== $userId) {
            return false;
        }

        $data = ['status' => $status];

        if ($status === 'completed') {
            $data['completed_at'] = now();
        }

        return $task->update($data);
    }
}
