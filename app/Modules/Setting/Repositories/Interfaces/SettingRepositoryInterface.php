<?php

namespace App\Modules\Setting\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface SettingRepositoryInterface extends BaseRepositoryInterface
{
    public function getFirstData();

    public function getByLanguage();

    public function getGlobalSettings();

    public function getCombinedSettings();

    public function createLanguageSetting($language);

    public function updateLanguageSetting($setting, array $data);

    public function createGlobalSetting();

    public function updateGlobalSetting($id, $data);
    public function prepareFeatures(array $features, $settingId);
    public function getTotalUserInSystem();
    public function getTotalFiles();
}
