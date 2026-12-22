<?php

namespace App\Modules\Setting\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\Setting\Repositories\Interfaces\SMTPConfigureRepositoryInterface;
use App\Modules\Setting\Services\Interfaces\SMTPConfigureServiceInterface;

class SMTPConfigureService extends BaseService implements SMTPConfigureServiceInterface
{
    protected $lessonService;

    public function __construct(
        SMTPConfigureRepositoryInterface $repository
    ) {
        parent::__construct($repository);
    }

}
