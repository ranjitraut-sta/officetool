<?php

namespace App\Modules\Setting\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SMTPConfigureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setting_id' => 'nullable|exists:settings,id',

            'features' => 'required|array',
            'features.smtp' => 'required|array',

            'features.smtp.MAIL_MAILER' => 'required|string|max:50',
            'features.smtp.MAIL_HOST' => 'required|string|max:255',
            'features.smtp.MAIL_PORT' => 'required|integer|min:1|max:65535',
            'features.smtp.MAIL_USERNAME' => 'required|string|max:255',
            'features.smtp.MAIL_PASSWORD' => 'nullable|string|max:255',
            'features.smtp.MAIL_ENCRYPTION' => 'nullable|in:tls,ssl',
            'features.smtp.MAIL_FROM_ADDRESS' => 'required|email|max:255',
            'features.smtp.MAIL_FROM_NAME' => 'required|string|max:255',
        ];
    }
}
