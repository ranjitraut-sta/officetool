<?php

namespace App\Modules\MediaLibarary\Models;

use Illuminate\Database\Eloquent\Model;

class MediaLibrarySetting extends Model
{
    protected $table = 'media_library_settings';

    protected $fillable = [
        'features',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'features' => 'array',
    ];

}
