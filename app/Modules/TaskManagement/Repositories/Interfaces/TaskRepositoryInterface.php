<?php

namespace App\Modules\TaskManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateForUser(int $userId, int $perPage, array $filters = []);
    public function paginateAll(int $perPage, array $filters = []);
    public function findByUser(int $userId, int $taskId);
    public function updateTaskStatus(int $taskId, string $status, ?int $userId = null): bool;
}
