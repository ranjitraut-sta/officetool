<?php

namespace App\Core\Hooks;

class LanguageHook
{
    /**
     * Get the current language from session.
     *
     * - Session ma 'language' key check garincha.
     * - Key exist nagare default 'en' return garcha.
     *
     * @return string Current language code (e.g., 'en', 'ne')
     */
    public static function getCurrentLanguage(): string
    {
        return session('language', 'en');
    }
}
