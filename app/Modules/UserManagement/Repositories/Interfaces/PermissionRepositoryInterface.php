<?php

namespace App\Modules\UserManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface PermissionRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllPermission();
    public function checkPermissionEnrollment($id);
}
