<?php

namespace App\Modules\UserManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function getUsers();

    public function keepLastLogin($userId);
    public function getAllActiveUsers();
    public function getBaseQuery();
    public function checkUserEnrollment($userId);
    public function getTotalUserInSystem();
    public function isUserLoggedIn($name);
    public function findByEmail($email);
    public function handleUserStstatus($id, $status);
}
