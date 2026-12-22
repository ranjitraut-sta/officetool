<?php

namespace App\Core\Services\Implementation;

use Anuzpandey\LaravelNepaliDate\LaravelNepaliDate;
use App\Core\Services\Interface\NepaliDateConversionServiceInterface;
use Illuminate\Support\Facades\Log;

class NepaliDateConversionService implements NepaliDateConversionServiceInterface
{
    /**
     * BS Date → AD Date (e.g. 2082-12-05 → 2026-03-19)
     */
    public function bsToAd($bsDate)
    {
        if (empty($bsDate)) {
            return null;
        }

        try {
            // Correct way (package le from() use garcha)
            return LaravelNepaliDate::from($bsDate)->toEnglishDate();   // ← yo main method ho

        } catch (\Exception $e) {
            Log::error('BS to AD conversion failed', [
                'bs_date' => $bsDate,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * AD Date → BS Date
     */
    public function adToBs($adDate)
    {
        if (empty($adDate)) {
            return null;
        }

        try {
            return LaravelNepaliDate::from($adDate)->toNepaliDate();    // ← yo main method ho

        } catch (\Exception $e) {
            Log::error('AD to BS conversion failed', [
                'ad_date' => $adDate,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}
