<?php

namespace App\Modules\MediaLibarary\Class;

use App\Modules\MediaLibarary\Services\Interfaces\MediaLibraryServiceInterface;
use App\Modules\MediaLibarary\Services\Interfaces\MediaLibrarySettingServiceInterface;

class MediaSettingHelper
{
    protected static $mediaLibrarayService;
    protected static $settingService;

    public static function init()
    {
        self::$mediaLibrarayService = app(MediaLibraryServiceInterface::class);
        self::$settingService = app(MediaLibrarySettingServiceInterface::class);
    }

    public static function validateSingleFileSizeLimit($fileSizeInBytes)
    {
        self::init();

        $setting = self::$settingService->getFirstRecord();

        if (!$setting || empty($setting->features)) {
            return [
                'status' => true,
            ];
        }

        $mediaLibrary = $setting->features ?? [];

        $maxFileSizeMb = (int) ($mediaLibrary['max_single_file_size'] ?? 0);

        $uploadedFileSizeMb = round($fileSizeInBytes / 1024 / 1024, 2);

        if ($maxFileSizeMb === 0) {
            return [
                'status' => true,
            ];
        }

        if ($uploadedFileSizeMb > $maxFileSizeMb) {
            return [
                'status' => false,
                'message' => 'File is too large. Maximum allowed size is ' . $maxFileSizeMb . ' MB.',
                'used' => $uploadedFileSizeMb . ' MB',
                'limit' => $maxFileSizeMb . ' MB',
            ];
        }

        return [
            'status' => true,
        ];
    }

    public static function checkMaximumFileUploadCount()
    {
        self::init();

        $setting = self::$settingService->getFirstRecord();
        $totalFilesCount = self::$mediaLibrarayService->getTotalFiles();


        if (!$setting || empty($setting->features)) {
            return [
                'status' => true,
            ];
        }

        $mediaLibrary = $setting->features ?? [];

        $maxFileCount = (int) ($mediaLibrary['max_file_upload_count'] ?? 0);

        if ($maxFileCount === 0) {
            return [
                'status' => true,
            ];
        }

        if ($totalFilesCount >= $maxFileCount) {
            return [
                'status' => false,
                'message' => 'You can upload maximum ' . $maxFileCount . ' files only.',
                'used' => $totalFilesCount,
                'limit' => $maxFileCount,
            ];
        }

        return [
            'status' => true,
        ];
    }
    public static function checkMaxFileSizes()
    {
        self::init();

        $setting = self::$settingService->getFirstRecord();
        $currentStorageMb = self::$mediaLibrarayService->getTotalFileSize();

        if (!$setting || empty($setting->features)) {
            return [
                'status' => true,
            ];
        }

        $mediaLibrary = $setting->features ?? [];

        $limitMb = (int) ($mediaLibrary['total_storage_limit'] ?? 0);

        if ($limitMb === 0) {
            return [
                'status' => true,
            ];
        }

        if ($currentStorageMb >= $limitMb) {
            return [
                'status' => false,
                'message' => 'Storage limit reached. Please free up space or upgrade your plan.',
                'used' => round($currentStorageMb, 2) . ' MB',
                'limit' => $limitMb . ' MB',
            ];
        }

        return [
            'status' => true,
        ];
    }

    public static function isImageCompressionEnabled()
    {
        self::init();

        $setting = self::$settingService->getFirstRecord();

        if (!$setting || empty($setting->features)) {
            return false;
        }

        $mediaLibrary = $setting->features ?? [];

        return (bool) ($mediaLibrary['enable_image_compression'] ?? false);
    }

    public static function getImageCompressionQuality()
    {
        self::init();

        $setting = self::$settingService->getFirstRecord();

        if (!$setting || empty($setting->features)) {
            return 80;
        }

        $mediaLibrary = $setting->features ?? [];

        return (int) ($mediaLibrary['image_compression_quality'] ?? 80);
    }
}
