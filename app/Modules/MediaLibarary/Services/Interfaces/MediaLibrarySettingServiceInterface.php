<?php

namespace App\Modules\MediaLibarary\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface MediaLibrarySettingServiceInterface extends BaseServiceInterface
{
    public function prepareFeatures(array $data);
}
