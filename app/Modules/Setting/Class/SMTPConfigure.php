<?php

namespace App\Modules\Setting\Class;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SMTPConfigure
{
    /**
     * Update SMTP variables in the .env file.
     *
     * @param array $data
     * @return bool
     */
    public static function updateEnv(array $data): bool
    {
        $envPath = base_path('.env');

        if (!File::exists($envPath)) {
            return false;
        }

        $envContent = File::get($envPath);

        // These keys should always be wrapped in quotes.
        $alwaysQuoted = [
            'MAIL_PASSWORD',
            'MAIL_FROM_NAME',
        ];

        foreach ($data as $key => $value) {

            if (is_array($value)) {
                continue;
            }

            $value = trim((string) $value);

            // Escape double quotes inside the value.
            $value = str_replace('"', '\"', $value);

            // Always quote these keys, or quote values containing spaces.
            if (in_array($key, $alwaysQuoted, true) || str_contains($value, ' ')) {
                $value = "\"{$value}\"";
            }

            $pattern = "/^" . preg_quote($key, '/') . "=.*/m";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace(
                    $pattern,
                    "{$key}={$value}",
                    $envContent
                );
            } else {
                $envContent .= PHP_EOL . "{$key}={$value}";
            }
        }

        File::put($envPath, $envContent);

        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        return true;
    }
}
