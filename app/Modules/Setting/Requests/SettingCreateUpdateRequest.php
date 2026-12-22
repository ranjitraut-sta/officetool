<?php

namespace App\Modules\Setting\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingCreateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'site_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'google_map' => 'nullable|string',

            'tagline' => 'nullable|string|max:255',

            // social links
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'tiktok' => 'nullable|url',
            'whatsapp' => 'nullable|string',
            'linkedin' => 'nullable|url',

            // multiple locations
            'locations' => 'nullable|array',
            'locations.*.name' => 'nullable|string|max:255',
            'locations.*.address' => 'nullable|string|max:500',
            'locations.*.email' => 'nullable|email|max:255',
            'locations.*.phone' => 'nullable|string|max:50',
            'locations.*.toll_free' => 'nullable|string|max:50',

            // images
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'logo_media_id' => 'nullable|integer',
            'logo_delete' => 'nullable|in:1,0',

            'favicon' => 'nullable|mimes:ico,png,jpg|max:2048',
            'favicon_media_id' => 'nullable|integer',
            'favicon_delete' => 'nullable|in:1,0',

            'footer_logo' => 'nullable|mimes:ico,png,jpg|max:2048',
            'footer_logo_media_id' => 'nullable|integer',
            'support_1_media_id' => 'nullable|integer',
            'support_2_media_id' => 'nullable|integer',
            'support_2_delete' => 'nullable|in:1,0',
            'support_1_delete' => 'nullable|in:1,0',
            'footer_logo_delete' => 'nullable|in:1,0',

            'default_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'default_image_media_id' => 'nullable|integer',
            'default_image_delete' => 'nullable|in:1,0',

            'languages' => 'nullable|array',
            'languages.*' => 'in:1,2',

            // options
            'options' => 'nullable|array',
            'options.*' => 'nullable|string|max:255',

            // settings flags
            'show_all_page' => 'nullable|boolean',
            'accept_multiple' => 'nullable|boolean',

            // extra
            'helpline' => 'nullable|string|max:100',

            'default_participants' => 'nullable|integer',
            'year_of_experience' => 'nullable|string',
            'achievement_title' => 'nullable|string',
            'opening_time' => 'nullable|string',
            'closing_time' => 'nullable|string',

            'login_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'login_image_media_id' => 'nullable|integer',
            'login_image_delete' => 'nullable|in:1,0',

            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',

        ];
    }
}
