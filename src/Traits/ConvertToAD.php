<?php

namespace Amd\DateConversion\Traits;

trait ConvertToAD
{
    public function toAD(): string
    {
        // 🔥 later: your BS -> AD logic
        return "{$this->year}-{$this->month}-{$this->day}";
    }
}
