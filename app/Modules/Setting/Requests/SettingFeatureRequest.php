<?php

namespace App\Modules\Setting\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingFeatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setting_id' => 'nullable|exists:settings,id',
            'features' => 'nullable|array',

            'features.ui' => 'nullable|array',
            'features.ui.date_format' => 'nullable|string|in:nepali,english',
        ];
    }
}
