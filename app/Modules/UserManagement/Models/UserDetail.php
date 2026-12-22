<?php

namespace App\Modules\UserManagement\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $table = 'user_details';

    protected $fillable = [
        'user_id',

        // Personal info
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'phone_number',
        'age_group',
        'organization_name',

        // Address info
        'province_id',
        'district_id',
        'municipality_id',
        'ward',
        'tole',

        // Media & settings
        'cover_image',
        'profile_image',
        'social_links',
        'settings',
    ];

    protected $casts = [
        'social_links' => 'array',
        'settings' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
