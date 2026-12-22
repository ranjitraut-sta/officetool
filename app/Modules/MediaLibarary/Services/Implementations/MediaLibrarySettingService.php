<?php

namespace App\Modules\MediaLibarary\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\MediaLibarary\Repositories\Interfaces\MediaLibrarySettingRepositoryInterface;
use App\Modules\MediaLibarary\Services\Interfaces\MediaLibraryServiceInterface;
use App\Modules\MediaLibarary\Services\Interfaces\MediaLibrarySettingServiceInterface;

class MediaLibrarySettingService extends BaseService implements MediaLibrarySettingServiceInterface
{
    protected $repository;
    protected $mediaLibraryService;


    public function __construct(MediaLibrarySettingRepositoryInterface $repository, MediaLibraryServiceInterface $mediaLibraryService)
    {
        $this->repository = $repository;
        $this->mediaLibraryService = $mediaLibraryService;
    }


    public function getFirstRecord()
    {
        $totalFilesCount = $this->mediaLibraryService->getTotalFiles();
        $firstRecord = $this->repository->getFirstRecord();

        $firstRecord['total_files'] = $totalFilesCount;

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
