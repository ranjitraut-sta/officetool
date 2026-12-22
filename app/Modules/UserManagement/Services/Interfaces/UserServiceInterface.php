<?php

namespace App\Modules\UserManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface UserServiceInterface extends BaseServiceInterface
{
    public function getPaginatedSearchResults(int $perPage, ?array $filters = []);
    public function getAllActiveUsers();
    public function getTotalUserInSystem();
    public function isUserLoggedIn($name);
    public function findByEmail($email);
    public function activeUserAccount($id);
    public function suspendUserAccount($id);
}
