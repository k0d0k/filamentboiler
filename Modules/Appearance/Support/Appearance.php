<?php

namespace Modules\Appearance\Support;

use Illuminate\Support\HtmlString;
use Modules\Core\Support\Skin;

/**
 * Reads the user's appearance preferences (language, direction, skin and colour
 * mode). Preferences are stored on the user record and mirrored in the session
 * so guests and freshly-changed settings behave consistently.
 */
class Appearance
{
    /** @return array<string, array<string, string>> */
    public static function locales(): array
    {
        return config('appearance.locales', []);
    }

    /** @return array<string, string> */
    public static function modes(): array
    {
        return config('appearance.modes', []);
    }

    /** @return array<string, array<string, mixed>> */
    public static function skins(): array
    {
        return config('appearance.skins', []);
    }

    /** @return array<int, string> */
    public static function localeKeys(): array
    {
        return array_keys(self::locales());
    }

    public static function locale(): string
    {
        $locale = session('locale') ?: auth()->user()?->locale ?: config('appearance.default_locale', 'id');

        return array_key_exists($locale, self::locales()) ? $locale : config('appearance.default_locale', 'id');
    }

    public static function dir(?string $locale = null): string
    {
        $locale ??= self::locale();

        return self::locales()[$locale]['dir'] ?? 'ltr';
    }

    public static function isRtl(?string $locale = null): bool
    {
        return self::dir($locale) === 'rtl';
    }

    public static function skin(): string
    {
        $skin = session('skin') ?: auth()->user()?->skin ?: config('appearance.default_skin', 'hijau');

        return array_key_exists($skin, self::skins()) ? $skin : config('appearance.default_skin', 'hijau');
    }

    public static function mode(): string
    {
        $mode = session('theme_mode') ?: auth()->user()?->theme_mode ?: config('appearance.default_mode', 'system');

        return array_key_exists($mode, self::modes()) ? $mode : 'system';
    }

    /**
     * Runtime <style> tag that repaints every --primary-* CSS variable.
     */
    public static function skinCss(): HtmlString
    {
        return Skin::css(self::skin());
    }
}
