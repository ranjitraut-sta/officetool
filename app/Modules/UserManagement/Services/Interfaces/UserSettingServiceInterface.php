<?php

namespace App\Modules\UserManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface UserSettingServiceInterface extends BaseServiceInterface
{
    public function prepareFeatures(array $data);
}
