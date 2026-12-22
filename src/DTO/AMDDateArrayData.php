<?php

namespace Amd\DateConversion\DTO;

class AMDDateArrayData
{
    public function __construct(
        public string $year,
        public string $month,
        public string $day,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            $data['year'],
            $data['month'],
            $data['day'],
        );
    }

    public function toArray(): array
    {
        return [
            'year' => $this->year,
            'month' => $this->month,
            'day' => $this->day,
        ];
    }
}
