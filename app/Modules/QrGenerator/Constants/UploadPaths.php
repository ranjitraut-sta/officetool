<?php

namespace App\Modules\QrGenerator\Constants;

class UploadPaths
{
    public const PATHS = [
        'THUMBNAIL' => [
            'path' => 'uploads/qrgenerator/thumbnails',
            'prefix' => 'thumb',
        ],
        'DOCUMENTS' => [
            'path' => 'uploads/qrgenerator/documents',
            'prefix' => 'doc',
        ],
    ];
}