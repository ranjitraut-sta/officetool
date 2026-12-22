<?php

namespace App\Modules\UserManagement\Class;

use App\Modules\UserManagement\Services\Interfaces\RoleServiceInterface;
use App\Modules\UserManagement\Services\Interfaces\UserSettingServiceInterface;

class RoleSetting
{
    protected static $roleservice;
    protected static $userSettingService;

    public static function init()
    {
        self::$roleservice = app(RoleServiceInterface::class);
        self::$userSettingService = app(UserSettingServiceInterface::class);
    }

    public static function canUserCreateMultipleAdmins(): bool
    {
        $features = self::getFeatures();

        $enabled = (bool) ($features['enable_multiple_super_admins'] ?? false);

        // Multiple super admins are allowed.
        if ($enabled) {
            return true;
        }

        // Count only super admins, not all users.
        $superAdminCount = self::$roleservice->getTotalSuperAdmins();

        // Allow creating only if there isn't already a super admin.
        return $superAdminCount === 0;
    }

    private static function getFeatures(): array
    {
        self::init();

        $setting = self::$userSettingService->getFirstRecord();

        return $setting->features ?? [];
    }
}
