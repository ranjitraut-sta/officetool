<?php
namespace App\Modules\UserManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\UserManagement\Repositories\Interfaces\UserSettingRepositoryInterface;
use App\Modules\UserManagement\Services\Interfaces\UserServiceInterface;
use App\Modules\UserManagement\Services\Interfaces\UserSettingServiceInterface;

class UserSettingService extends BaseService implements UserSettingServiceInterface
{
    protected $userService;

    public function __construct(
        UserSettingRepositoryInterface $repository,
        UserServiceInterface $userService
    ) {
        parent::__construct($repository);
        $this->userService = $userService;
    }

    public function getFirstRecord()
    {
        $totalFilesCount = $this->userService->getTotalUserInSystem();
        $firstRecord = $this->repository->getFirstRecord();

        $firstRecord['currentSysytemUsers'] = $totalFilesCount;

        return $firstRecord;
    }


    public function prepareFeatures(array $data)
    {
        $settingId = $data['setting_id'] ?? null;

        $userId = $this->getCurrentLoginUserId();

        $features = $data['features'] ?? [];

        $payload = [
            'features' => $features,
            'updated_by' => $userId,
        ];

        // only set created_by on insert
        if (!$settingId) {
            $payload['created_by'] = $userId;
        }

        return $this->repository->updateOrCreate(
            ['id' => $settingId],
            $payload
        );
    }
}
