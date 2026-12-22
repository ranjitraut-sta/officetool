<?php

namespace Amd\DateConversion\Traits;

trait Helper
{
    public function pad(int|string $value): string
    {
        return str_pad($value, 2, '0', STR_PAD_LEFT);
    }

    public function toInt(): array
    {
        return [
            (int) $this->year,
            (int) $this->month,
            (int) $this->day,
        ];
    }
}
