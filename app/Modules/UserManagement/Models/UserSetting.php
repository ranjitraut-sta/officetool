<?php

namespace App\Modules\UserManagement\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $table = 'user_settings';

    protected $fillable = [
        'features',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'features' => 'array',
    ];
}
