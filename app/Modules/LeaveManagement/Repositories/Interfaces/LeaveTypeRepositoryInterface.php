<?php

namespace App\Modules\LeaveManagement\Repositories\Interfaces;

use App\Core\Repositories\Interface\BaseRepositoryInterface;

interface LeaveTypeRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveTypes();

    public function getOptions();

    public function findOrFailById(int $id);
}