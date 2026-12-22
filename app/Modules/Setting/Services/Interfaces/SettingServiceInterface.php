<?php

namespace App\Modules\Setting\Services\Interfaces;
use App\Core\Services\Interface\BaseServiceInterface;

interface SettingServiceInterface extends BaseServiceInterface
{
    public function getByLanguage();

    public function getGlobalSettings();

    public function getFirstData();

    public function updateSettings(array $data, $id = null);
    public function get(string $key, $default = null);
    public function prepareFeatures(array $data);
    public function prepareSettings();
}
