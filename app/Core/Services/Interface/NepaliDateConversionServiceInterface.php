<?php

namespace App\Core\Services\Interface;

interface NepaliDateConversionServiceInterface
{
    public function bsToAd($bsDate);
    public function adToBs($adDate);
}
