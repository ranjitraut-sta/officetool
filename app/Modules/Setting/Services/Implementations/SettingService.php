<?php

namespace App\Modules\Setting\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Core\Traits\HasPaginatedSearch;
use App\Core\Utils\MediaFieldHandler;
use App\Modules\Setting\Repositories\Interfaces\SettingRepositoryInterface;
use App\Modules\Setting\Services\Interfaces\SettingServiceInterface;

class SettingService extends BaseService implements SettingServiceInterface
{
    use HasPaginatedSearch;

    public function __construct(SettingRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getByLanguage()
    {
        return $this->repository->getByLanguage();
    }

    public function getGlobalSettings()
    {
        return $this->repository->getGlobalSettings();
    }

    public function getFirstData()
    {
        return $this->repository->getFirstData();
    }

    /**
     * MAIN SAVE LOGIC (FIXED & CLEAN)
     */
    public function updateSettings(array $data, $id = null): void
    {
        // =========================
        // Media Handling
        // =========================
        $data = MediaFieldHandler::handle($data, [
            'logo',
            'favicon',
            'default_image',
            'footer_logo',
            'support_1',
            'support_2',
            'login_image'
        ]);

        $this->repository->updateGlobalSetting($id, $data);
    }


    public function get(string $key, $default = null)
    {
        $setting = $this->repository->getFirstData();

        if (!$setting) {
            return $default;
        }

        return data_get($setting->features, $key, $default);
    }

    public function prepareSettings()
    {
        $headerTitle = 'Site Features';
        $setting = $this->getByLanguage();
        $currentSysytemUsers = $this->repository->getTotalUserInSystem();
        $totalFilesCount = $this->repository->getTotalFiles();

        return [
            'header_title' => $headerTitle,
            'setting' => $setting,
            'currentSysytemUsers' => $currentSysytemUsers,
            'totalFilesCount' => $totalFilesCount,
        ];
    }

    public function prepareFeatures(array $data)
    {
        $settingId = $data['setting_id'];
        $features = $data['features'];

        return $this->repository->prepareFeatures($features, $settingId);
    }
}
