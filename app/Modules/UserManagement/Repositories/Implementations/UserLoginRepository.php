<?php

namespace App\Modules\UserManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\UserManagement\Models\UserLogin;

class UserLoginRepository extends BaseRepository
{
    protected $model;

    public function __construct(UserLogin $model)
    {
        parent::__construct($model);
    }
}
