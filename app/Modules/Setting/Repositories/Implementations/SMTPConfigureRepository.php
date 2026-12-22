<?php

namespace App\Modules\Setting\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\Setting\Models\Setting;
use App\Modules\Setting\Repositories\Interfaces\SMTPConfigureRepositoryInterface;

class SMTPConfigureRepository extends BaseRepository implements SMTPConfigureRepositoryInterface
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

}
