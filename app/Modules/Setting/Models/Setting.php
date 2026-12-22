<?php

namespace App\Modules\Setting\Models;

use App\Core\Model\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends BaseModel
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'site_name',
        'address',
        'phone',
        'language',

        'email',
        'logo',
        'favicon',
        'facebook',
        'twitter',
        'instagram',
        'youtube',
        'tiktok',
        'whatsapp',
        'linkedin',
        'google_map',
        'locations',
        'default_image',
        'footer_logo',
        'languages',
        'options',

        'opening_time',
        'closing_time',

        'default_participants',
        'year_of_experience',
        'achievement_title',
        'support_1',
        'support_2',
        'login_image',
        'features',
    ];

    protected $casts = [
        'locations' => 'array',
        'languages' => 'array',
        'options' => 'array',
        'features' => 'array',
    ];
}
