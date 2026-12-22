<?php

namespace Amd\DateConversion\Traits;

trait ConvertToBS
{
    public function toBS(): string
    {
        // 🔥 later: your AD -> BS logic
        return "{$this->year}-{$this->month}-{$this->day}";
    }
}
