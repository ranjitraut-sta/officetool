<?php

namespace App\Modules\LeaveManagement\Requests;

use App\Core\Request\BaseFormRequest;

class RejectLeaveRequest extends BaseFormRequest
{
    protected function getCreateRules(): array
    {
        return [
            'comment' => ['required', 'string', 'max:1000'],
        ];
    }

    protected function getCreateMessages(): array
    {
        return [
            'comment.required' => 'A rejection reason is required.',
        ];
    }
}