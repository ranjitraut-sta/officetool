<?php

namespace App\Modules\LeaveManagement\Requests;

use App\Core\Request\BaseFormRequest;

class ApproveLeaveRequest extends BaseFormRequest
{
    protected function getCreateRules(): array
    {
        return [
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }
}