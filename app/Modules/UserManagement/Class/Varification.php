<?php

namespace App\Modules\UserManagement\Class;

use App\Modules\UserManagement\Services\Interfaces\UserServiceInterface;
use App\Modules\UserManagement\Services\Interfaces\UserSettingServiceInterface;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;

class Varification
{
    protected static $userService;
    protected static $userSettingService;

    public static function init()
    {
        self::$userService = app(UserServiceInterface::class);
        self::$userSettingService = app(UserSettingServiceInterface::class);
    }

    public static function sendEmailVerificationLink($email)
    {
        $userService = app(UserServiceInterface::class);

        $user = $userService->findByEmail($email);

        if (!$user) {
            return;
        }

        $url = URL::temporarySignedRoute(
            'email.verify',
            now()->addMinutes(60),
            ['id' => $user->id]
        );

        self::sendEmailNotification($user->email, $url);
    }

    public static function sendEmailNotification($email, $url)
    {
        $email = $email ?? 'hayama9294@synsky.com';

        Mail::raw("Click to verify your email: " . $url, function ($message) use ($email) {
            $message->to($email)
                ->subject('Email Verification');
        });
    }

}
