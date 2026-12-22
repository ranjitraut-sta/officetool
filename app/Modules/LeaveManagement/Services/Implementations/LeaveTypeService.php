<?php

namespace App\Modules\LeaveManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveTypeRepositoryInterface;
use App\Modules\LeaveManagement\Services\Interfaces\LeaveTypeServiceInterface;

class LeaveTypeService extends BaseService implements LeaveTypeServiceInterface
{
    public function __construct(LeaveTypeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getActiveTypes()
    {
        return $this->repository->getActiveTypes();
    }

    public function getOptions()
    {
        return $this->repository->getOptions();
    }

    public function findOrFail(int $id)
    {
        return $this->repository->findOrFailById($id);
    }
}