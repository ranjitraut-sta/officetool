<?php

namespace App\Modules\LeaveManagement\Requests;

use App\Core\Request\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreLeaveRequest extends BaseFormRequest
{
    protected function getCreateRules(): array
    {
        return [
            'leave_type_id' => ['required', 'integer', Rule::exists('leave_types', 'id')->where('status', 'active')],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_half_day' => ['nullable', 'boolean'],
            'end_half_day' => ['nullable', 'boolean'],
            'reason' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'max:2048', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ];
    }

    protected function getCreateMessages(): array
    {
        return [
            'leave_type_id.required' => 'Please select a leave type.',
            'leave_type_id.exists' => 'The selected leave type is not available.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'attachment.max' => 'Attachment must be smaller than 2 MB.',
        ];
    }
}