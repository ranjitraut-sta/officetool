<?php
namespace App\Modules\UserManagement\Services\Implementations;

use App\Core\Helpers\FilePathHelper;
use App\Core\Services\Implementation\BaseService;
use App\Core\Traits\HasPaginatedSearch;
use App\Core\Utils\DatePreferenceHelper;
use App\Modules\UserManagement\Class\UserSettingHelper;
use App\Modules\UserManagement\DTOs\User\UserDto;
use App\Modules\UserManagement\Enums\userStatausEnum;
use App\Modules\UserManagement\Repositories\Interfaces\UserRepositoryInterface;
use App\Modules\UserManagement\Services\Interfaces\UserServiceInterface;

class UserService extends BaseService implements UserServiceInterface
{
    use HasPaginatedSearch;

    public function __construct(
        UserRepositoryInterface $repository,
    ) {
        parent::__construct($repository);
    }

    public function createRecord($data)
    {
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $data['created_by'] = $this->getCurrentLoginUserId();

        // enforce limit (this will STOP execution if not allowed)
        $this->checkUserRegistrationLimit();

        return $this->repository->createRecord($data);
    }

    private function checkUserRegistrationLimit(): void
    {
        $allowed = UserSettingHelper::checkUserRegistration();

        if (!$allowed) {
            throw new \Exception('User registration limit reached. Please contact admin. For further details, refer to the documentation.');
        }
    }

    public function updateRecord($data, int $id)
    {
        $existingUser = $this->repository->findById($id);
        if (!empty($data['password'])) {
            // New password encrypt
            $data['password'] = bcrypt($data['password']);
        } else {
            // Keep old password
            $data['password'] = $existingUser->password;
        }

        $data['updated_by'] = $this->getCurrentLoginUserId();

        return $this->repository->updateRecord($id, $data);
    }

    public function getPaginatedSearchResults(int $perPage, ?array $filters = [])
    {
        $filtersData = $this->prepareFilters($filters);

        $baseQuery = $this->repository->getBaseQuery();

        return $this->hasPaginatedWithSearch(
            perPage: $perPage,
            filters: $filtersData,
            searchableFields: ['users.name', 'users.email'],
            dtoClass: UserDto::class,

            useFromCollection: false,
            sortDir: 'asc',
            sortBy: 'users.display_order',
            baseQuery: $baseQuery,
        );
    }

    // Prepare filters for paginated search
    private function prepareFilters($filters)
    {
        $dateFilters = DatePreferenceHelper::normalizeFilters($filters);

        $filters = [
            'search' => $filters['keywords'] ?? null,
            'status' => $filters['status'] ?? null,
            'role_id' => $filters['role_id'] ?? null,
            'is_system_created' => $filters['is_system_created'] ?? null,
            'date_filters' => [
                'users.created_at' => [
                    'from' => $dateFilters['from_date'] ?? null,
                    'to' => $dateFilters['to_date'] ?? null,
                ],
            ],
        ];

        return $filters;
    }

    public function findById(int $id)
    {
        $user = $this->repository->findById($id);
        if (!$user) {
            return null;
        }
        $user->profile_image_url = FilePathHelper::getUrl($user->profile_image, 'PROFILE_IMAGE_PATH');

        return $user;
    }

    public function getAllActiveUsers()
    {
        return $this->repository->getAllActiveUsers();
    }

    public function deleteRecord(int $id)
    {
        $checkUserEnrollment = $this->repository->checkUserEnrollment($id);

        if ($checkUserEnrollment) {
            return [
                'status' => false,
                'message' => 'This user has enrolled in a course. You cannot delete this user.',
            ];
        }

        $this->repository->deleteRecord($id);

        return [
            'status' => true,
            'message' => 'User deleted successfully.',
        ];
    }

    public function getTotalUserInSystem()
    {
        return $this->repository->getTotalUserInSystem();
    }

    public function isUserLoggedIn($name)
    {
        return $this->repository->isUserLoggedIn($name);
    }

    public function findByEmail($email)
    {
        return $this->repository->findByEmail($email);
    }

    public function activeUserAccount($id): array
    {
        $status = userStatausEnum::Active->value;
        $record = $this->repository->handleUserStstatus($id, $status);

        if ($record) {
            return [
                'status' => true,
                'type' => 'success',
                'message' => 'User account activated successfully.',
            ];
        }

        return [
            'status' => false,
            'type' => 'error',
            'message' => 'User account activation failed.',
        ];
    }

    public function suspendUserAccount($id): array
    {
        $user = $this->repository->findById($id);

        if (!$user) {
            return [
                'status' => false,
                'type' => 'error',
                'message' => 'User not found.',
            ];
        }

        if ($user->status == userStatausEnum::Active->value) {

            $this->repository->handleUserStstatus(
                $id,
                userStatausEnum::Suspended->value
            );

            return [
                'status' => true,
                'type' => 'success',
                'message' => 'User account suspended successfully.',
            ];
        }

        if ($user->status == userStatausEnum::Suspended->value) {

            $this->repository->handleUserStstatus(
                $id,
                userStatausEnum::Active->value
            );

            return [
                'status' => true,
                'type' => 'success',
                'message' => 'User account activated successfully.',
            ];
        }

        return [
            'status' => false,
            'type' => 'error',
            'message' => 'Only active and suspended accounts can be changed.',
        ];
    }
}
