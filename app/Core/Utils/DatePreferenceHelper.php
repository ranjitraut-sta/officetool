<?php

namespace App\Core\Utils;

use App\Core\Services\Implementation\NepaliDateConversionService;
use App\Modules\Setting\Services\Implementations\SettingService;

class DatePreferenceHelper
{
    protected static $settingService;
    protected static $nepaliDateService;

    public static function init()
    {
        self::$settingService = app(SettingService::class);
        self::$nepaliDateService = app(NepaliDateConversionService::class);
    }

    /**
     * Get current system date format
     */
    public static function format(): string
    {
        self::init();

        return self::$settingService->get('ui.date_format', 'english');
    }

    /**
     * Check if Nepali date system is enabled
     */
    public static function isNepali(): bool
    {
        return self::format() === 'nepali';
    }

    /**
     * Normalize date filters (BS → AD if needed)
     */
    public static function normalizeFilters(array $filters): array
    {
        self::init();

        $fromDate = $filters['from_date'] ?? null;
        $toDate = $filters['to_date'] ?? null;

        if (self::isNepali()) {

            if ($fromDate) {
                $fromDate = self::$nepaliDateService->bsToAd($fromDate);
            }

            if ($toDate) {
                $toDate = self::$nepaliDateService->bsToAd($toDate);
            }
        }

        return [
            'from_date' => $fromDate,
            'to_date' => $toDate,
        ];
    }
}
