<?php

namespace App\Modules\UserManagement\Helpers;

use Illuminate\Http\Request;

class UserAgentHelper
{
    public static function getDeviceType(Request $request): string
    {
        $agent = $request->userAgent();

        if (str_contains($agent, 'Mobile')) {
            return 'Mobile';
        } elseif (str_contains($agent, 'Tablet')) {
            return 'Tablet';
        } else {
            return 'Desktop';
        }
    }

    public static function getBrowser(Request $request): string
    {
        $agent = $request->userAgent();

        if (str_contains($agent, 'Chrome')) {
            return 'Chrome';
        } elseif (str_contains($agent, 'Firefox')) {
            return 'Firefox';
        } elseif (str_contains($agent, 'Safari') && ! str_contains($agent, 'Chrome')) {
            return 'Safari';
        } elseif (str_contains($agent, 'Edge')) {
            return 'Edge';
        } else {
            return 'Other';
        }
    }

    public static function getOS(Request $request): string
    {
        $agent = $request->userAgent();

        if (str_contains($agent, 'Windows')) {
            return 'Windows';
        } elseif (str_contains($agent, 'Macintosh')) {
            return 'macOS';
        } elseif (str_contains($agent, 'Linux')) {
            return 'Linux';
        } elseif (str_contains($agent, 'Android')) {
            return 'Android';
        } elseif (str_contains($agent, 'iPhone') || str_contains($agent, 'iPad')) {
            return 'iOS';
        } else {
            return 'Other';
        }
    }

    public static function parse(Request $request): array
    {
        return [
            'device_type' => self::getDeviceType($request),
            'browser' => self::getBrowser($request),
            'os' => self::getOS($request),
        ];
    }
}
