<?php

namespace App\Modules\LeaveManagement\Services\Interfaces;

use App\Core\Services\Interface\BaseServiceInterface;

interface LeaveTypeServiceInterface extends BaseServiceInterface
{
    public function getActiveTypes();

    public function getOptions();

    public function findOrFail(int $id);
}