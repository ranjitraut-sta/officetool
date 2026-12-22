<?php

namespace App\Modules\UserManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Core\Traits\HasPaginatedSearch;
use App\Modules\UserManagement\Repositories\Interfaces\PermissionRepositoryInterface;
use App\Modules\UserManagement\Services\Interfaces\PermissionServiceInterface;

class PermissionService extends BaseService implements PermissionServiceInterface
{
    use HasPaginatedSearch;
    public function __construct(PermissionRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getAllPermission()
    {
        $baseQuery = $this->repository->getAllPermission();
        return $baseQuery;
    }

    public function bulkDestroy($ids)
    {
        $blocked = [];
        $deletable = [];

        // Separate clean IDs from enrolled IDs
        foreach ($ids as $id) {
            if ($this->repository->checkPermissionEnrollment($id)) {
                $blocked[] = (int) $id;
            } else {
                $deletable[] = (int) $id;
            }
        }

        // Scenario 1: All selected items are blocked
        if (empty($deletable)) {
            return [
                'success' => false,
                'message' => 'Selected permissions are assigned to roles and cannot be deleted.',
                'blocked_ids' => $blocked,
                'deleted_ids' => []
            ];
        }

        // Execute deletion only for unassigned permissions
        $this->repository->bulkDestroy($deletable);

        // Scenario 2: Partial deletion (Some deleted, some blocked)
        if (!empty($blocked)) {
            return [
                'success' => true,
                'is_partial' => true,
                'message' => 'Some permissions were deleted. However, ' . count($blocked) . ' items are active in roles and were skipped.',
                'blocked_ids' => $blocked,
                'deleted_ids' => $deletable
            ];
        }

        // Scenario 3: Perfect deletion (All requested items deleted)
        return [
            'success' => true,
            'is_partial' => false,
            'message' => 'All selected permissions deleted successfully.',
            'blocked_ids' => [],
            'deleted_ids' => $deletable
        ];
    }
}
