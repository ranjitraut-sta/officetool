<?php

namespace App\Modules\MediaLibarary\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\MediaLibarary\Models\MediaLibrarySetting;
use App\Modules\MediaLibarary\Repositories\Interfaces\MediaLibrarySettingRepositoryInterface;

class MediaLibrarySettingRepository extends BaseRepository implements MediaLibrarySettingRepositoryInterface
{
    protected $model;

    public function __construct(MediaLibrarySetting $model)
    {
        $this->model = $model;
    }

}
