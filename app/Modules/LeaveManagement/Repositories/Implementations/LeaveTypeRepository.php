<?php

namespace App\Modules\LeaveManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\LeaveManagement\Models\LeaveType;
use App\Modules\LeaveManagement\Repositories\Interfaces\LeaveTypeRepositoryInterface;

class LeaveTypeRepository extends BaseRepository implements LeaveTypeRepositoryInterface
{
    public function __construct(LeaveType $model)
    {
        parent::__construct($model);
    }

    public function getActiveTypes()
    {
        return $this->model
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    public function getOptions()
    {
        return $this->getActiveTypes()->pluck('name', 'id');
    }

    public function findOrFailById(int $id)
    {
        return $this->model->findOrFail($id);
    }
}