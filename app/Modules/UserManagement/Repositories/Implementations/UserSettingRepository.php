<?php

namespace App\Modules\UserManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\UserManagement\Models\UserSetting;
use App\Modules\UserManagement\Repositories\Interfaces\UserSettingRepositoryInterface;

class UserSettingRepository extends BaseRepository implements UserSettingRepositoryInterface
{
    protected $model;

    public function __construct(UserSetting $model)
    {
        parent::__construct($model);
    }

}
