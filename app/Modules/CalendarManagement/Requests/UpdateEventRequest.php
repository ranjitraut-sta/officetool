<?php

namespace App\Modules\CalendarManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'event_type' => ['required', 'in:meeting,holiday,notice,deadline,birthday'],
            'color' => ['nullable', 'string', 'size:7'],
            'is_all_day' => ['nullable', 'boolean'],
        ];
    }
}
