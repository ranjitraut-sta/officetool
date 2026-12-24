<?php

namespace App\Modules\TaskManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface TaskManagementServiceInterface extends BaseServiceInterface
{
    public function getMyTasks(int $userId, array $filters, int $perPage);
    public function getAllTasks(array $filters, int $perPage);
    public function createTask(array $data, int $createdBy);
    public function updateTask(int $id, array $data, int $updatedBy);
    public function deleteTask(int $id);
    public function markComplete(int $id, int $userId);
    public function markInProgress(int $id, int $userId);
    public function cancelTask(int $id, int $userId);
    public function findTask(int $id);
}
