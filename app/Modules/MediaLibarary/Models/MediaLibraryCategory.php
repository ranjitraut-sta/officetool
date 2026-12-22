<?php

namespace App\Modules\MediaLibarary\Models;

use Illuminate\Database\Eloquent\Model;

class MediaLibraryCategory extends Model
{
    protected $table = 'media_library_categories';

    protected $fillable = [
        'title',
        'uploaded_by',
    ];
}
