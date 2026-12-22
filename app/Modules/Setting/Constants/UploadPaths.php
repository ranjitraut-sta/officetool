<?php

namespace App\Modules\Setting\Constants;

class UploadPaths
{
    public const PATHS = [
        'THUMBNAIL' => [
            'path' => 'uploads/setting/thumbnails',
            'prefix' => 'thumb',
        ],
        'DOCUMENTS' => [
            'path' => 'uploads/setting/documents',
            'prefix' => 'doc',
        ],
    ];
}