<?php

namespace App\Modules\MediaLibarary\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MediaSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setting_id' => 'nullable|exists:media_library_settings,id',
            'features' => 'nullable|array',

            'features.max_file_upload_count' => 'nullable|integer|min:1',
            'features.max_single_file_size' => 'nullable|integer|min:1',
            'features.total_storage_limit' => 'nullable|integer|min:1',
            'features.enable_image_compression' => 'nullable|boolean',
            'features.image_compression_quality' => 'nullable|integer|min:1,max:100',
        ];
    }
}
