<?php

namespace App\Modules\MediaLibarary\Repositories\Implementations;

use App\Modules\MediaLibarary\Models\MediaLibrary;

class MediaLibraryReportRepository
{
    protected $model;

    public function __construct(MediaLibrary $model)
    {
        $this->model = $model;
    }

}
