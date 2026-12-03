<?php

namespace Modules\Core\Support;

use Illuminate\Support\HtmlString;

/**
 * Builds the runtime CSS variable overrides for the selected skin so the whole
 * Filament UI re-themes without a rebuild.
 */
class Skin
{
    public static function all(): array
    {
        return config('appearance.skins', []);
    }

    public static function get(?string $key = null): array
    {
        $key ??= app_skin();

        return self::all()[$key] ?? reset(self::all()) ?: [];
    }

    public static function primary(?string $key = null): array
    {
        return self::get($key)['primary'] ?? [];
    }

    /**
     * Return a <style> tag that overrides the --primary-* CSS variables.
     */
    public static function css(?string $key = null): HtmlString
    {
        $primary = self::primary($key);

        if ($primary === []) {
            return new HtmlString('');
        }

        $vars = collect($primary)
            ->map(fn ($color, $shade) => "--primary-{$shade}: {$color};")
            ->implode('');

        return new HtmlString("<style>:root,.dark{ {$vars} }</style>");
    }

    /**
     * Filament expects a colour palette array; convert our hex ramp.
     */
    public static function toFilamentColors(?string $key = null): array
    {
        return collect(self::primary($key))
            ->mapWithKeys(function (string $hex, int $shade): array {
                return [$shade => self::hexToOklch($hex)];
            })
            ->all();
    }

    /**
     * Very small hex -> oklch converter so we can hand Filament a palette.
     * Filament accepts raw CSS colour strings inside the palette array.
     */
    public static function hexToOklch(string $hex): string
    {
        return $hex; // Filament accepts hex strings inside palette arrays.
    }
}
