<?php

namespace App\Modules\AuthManagement\Class;

use App\Modules\UserManagement\Services\Interfaces\UserSettingServiceInterface;

class AuthSettings
{
    protected static $userSettingService;

    public static function init()
    {
        self::$userSettingService = app(UserSettingServiceInterface::class);
    }

    public static function allowsMultipleDeviceLogin(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['multi_device_login'] ?? false);
    }

    public static function allowsEmailVerification(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['approval_workflow'] === 'email_verification' ?? false);
    }

    public static function allowsOtpVerification(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['approval_workflow'] === 'otp_verification' ?? false);
    }

    public static function allowsAdminApproval(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['approval_workflow'] === 'admin_approval' ?? false);
    }

    public static function allowsImmediateApproval(): bool
    {
        $features = self::getFeatures();

        return (bool) ($features['approval_workflow'] === 'immediate' ?? false);
    }

    private static function getFeatures(): array
    {
        self::init();

        $setting = self::$userSettingService->getFirstRecord();

        return $setting->features ?? [];
    }
}
