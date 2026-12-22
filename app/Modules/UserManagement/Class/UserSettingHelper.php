<?php

namespace App\Modules\UserManagement\Class;

use App\Modules\UserManagement\Services\Interfaces\UserServiceInterface;
use App\Modules\UserManagement\Services\Interfaces\UserSettingServiceInterface;

class UserSettingHelper
{
    protected static $userService;
    protected static $userSettingService;

    public static function init()
    {
        self::$userService = app(UserServiceInterface::class);
        self::$userSettingService = app(UserSettingServiceInterface::class);
    }

    public static function canUserRegisterPublicly(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['public_registration_enabled'] ?? false);
    }

    public static function checkUserRegistration(): bool
    {
        $features = self::getFeatures();

        $limit = (int) ($features['registration_limit'] ?? 0);

        $currentUsers = self::$userService->getTotalUserInSystem();

        if ($limit === 0) {
            return true;
        }

        return $currentUsers < $limit;
    }


    public static function isMultiDeviceLoginEnabled(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['multi_device_login'] ?? false);
    }

    public static function canUserForgetPassword(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['forget_password'] ?? false);
    }


    private static function getFeatures(): array
    {
        self::init();

        $setting = self::$userSettingService->getFirstRecord();

        return $setting->features ?? [];
    }
}
