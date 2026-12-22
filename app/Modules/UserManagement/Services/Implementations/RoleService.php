<?php

namespace App\Modules\UserManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Core\Traits\HasPaginatedSearch;
use App\Modules\UserManagement\Class\RoleSetting;
use App\Modules\UserManagement\DTOs\Role\RoleDto;
use App\Modules\UserManagement\Repositories\Interfaces\RoleRepositoryInterface;
use App\Modules\UserManagement\Services\Interfaces\RoleServiceInterface;

use Illuminate\Database\QueryException;

class RoleService extends BaseService implements RoleServiceInterface
{
    use HasPaginatedSearch;

    public function __construct(RoleRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getRoleNameByRoleId(int $id): string
    {
        return $this->repository->getRoleNameByRoleId($id);
    }

    public function getPermissionIdsByRoleId(int $id): array
    {
        return $this->repository->getPermissionIdsByRoleId($id)->toArray();
    }

    public function getPaginatedSearchResults(int $perPage, ?string $search = null)
    {
        $filters = ['search' => $search];
        return $this->hasPaginatedWithSearch(
            perPage: $perPage,
            filters: $filters,
            searchableFields: ['name'],
            dtoClass: RoleDto::class,
            useFromCollection: false,
            sortDir: 'asc',
            sortBy: 'display_order',
            baseQuery: null
        );
    }


    public function createRecord($data)
    {
        if ($response = $this->validateMultipleSuperAdmins()) {
            return $response;
        }

        $record = $this->repository->createRecord($data);

        return [
            'status' => true,
            'message' => 'Record created successfully.',
            'data' => $record,
        ];
    }

    public function updateRecord($data, $id)
    {
        if ($response = $this->validateMultipleSuperAdmins()) {
            return $response;
        }

        $record = $this->repository->updateRecord($id, $data);

        return [
            'status' => true,
            'message' => 'Record updated successfully.',
            'data' => $record,
        ];
    }

    private function validateMultipleSuperAdmins(): ?array
    {
        if (!RoleSetting::canUserCreateMultipleAdmins()) {
            return [
                'status' => false,
                'message' => 'You cannot create multiple super admins. Please check the settings.',
            ];
        }

        return null;
    }

    public function deleteRecord($id)
    {
        try {

            $this->repository->deleteRecord($id);

            return [
                'status' => true,
                'message' => 'Record deleted successfully.',
            ];

        } catch (QueryException $e) {

            if ($e->getCode() == 23000) {

                return [
                    'status' => false,
                    'message' => 'This Role Has Assign To User Can Not Delete. Please Unassign User From This Role.',
                ];
            }

            return [
                'status' => false,
                'message' => 'Something went wrong while deleting the record.',
            ];
        }
    }

    public function getTotalSuperAdmins(): int
    {
        return $this->repository->getTotalSuperAdmins();
    }

}
