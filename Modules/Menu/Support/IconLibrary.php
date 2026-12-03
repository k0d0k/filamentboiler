<?php

namespace Modules\Menu\Support;

use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/**
 * The palette of icons offered by the dynamic menu picker. Backed by Filament's
 * Heroicon enum so every icon renders correctly wherever it is used.
 */
class IconLibrary
{
    /**
     * @return array<string, string>  value => label
     */
    public static function outlined(): array
    {
        return collect(Heroicon::cases())
            ->filter(fn (Heroicon $icon) => Str::startsWith($icon->value, 'o-'))
            ->mapWithKeys(fn (Heroicon $icon) => [
                $icon->value => Str::headline(Str::after($icon->value, 'o-')),
            ])
            ->all();
    }

    /**
     * Resolve a stored value to a Heroicon enum (or null when unknown).
     */
    public static function resolve(?string $value): ?Heroicon
    {
        if (blank($value)) {
            return null;
        }

        return Heroicon::tryFrom($value) ?? Heroicon::tryFrom('o-'.Str::after($value, 'o-'));
    }
}
