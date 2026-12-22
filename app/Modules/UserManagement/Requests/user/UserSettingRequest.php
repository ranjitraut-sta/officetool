<?php

namespace App\Modules\UserManagement\Requests\user;

use Illuminate\Foundation\Http\FormRequest;

class UserSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setting_id' => 'nullable|exists:user_settings,id',
            'features' => 'nullable|array',

            'features.public_registration_enabled' => 'nullable|boolean',
            'features.registration_limit' => 'nullable|integer|min:1',
            'features.multi_device_login' => 'nullable|boolean',
            'features.forget_password' => 'nullable|boolean',
            'features.enable_multiple_super_admins' => 'nullable|boolean',
            'features.approval_workflow' => 'nullable|in:immediate,admin_approval,email_verification,otp_verification',
        ];
    }
}
