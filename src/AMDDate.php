<?php

namespace Amd\DateConversion;

use Amd\DateConversion\Traits\CalendarDateDataTrait;
use Amd\DateConversion\Traits\DiffForHumansTrait;
use Amd\DateConversion\Traits\EnglishDateTrait;
use Amd\DateConversion\Traits\HelperTrait;
use Amd\DateConversion\Traits\IsLeapYearTrait;
use Amd\DateConversion\Traits\NepaliDateTrait;
use Illuminate\Support\Str;

class AMDDate
{
    use CalendarDateDataTrait;
    use DiffForHumansTrait;
    use EnglishDateTrait;
    use HelperTrait;
    use IsLeapYearTrait;
    use NepaliDateTrait;

    public function __construct(
        public int|string $year,
        public int|string $month,
        public int|string $day,
    ) {}

    public static function from(string $date): self
    {
        [$year, $month, $day] = Str::of($date)->explode('-')->toArray();

        return new self((int) $year, (int) $month, (int) $day);
    }
}
