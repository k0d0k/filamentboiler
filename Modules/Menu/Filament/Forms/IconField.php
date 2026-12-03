<?php

namespace Modules\Menu\Filament\Forms;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Modules\Menu\Support\IconLibrary;

/**
 * Reusable "icon select + live preview" pair. The preview updates the instant
 * an icon is chosen so the user sees the actual glyph, not just its name.
 *
 * @return array<int, \Filament\Schemas\Components\Component>
 */
class IconField
{
    public static function make(string $name = 'icon', string $label = 'Ikon'): array
    {
        return [
            Select::make($name)
                ->label($label)
                ->options(IconLibrary::outlined())
                ->searchable()
                ->native(false)
                ->live()
                ->placeholder('Pilih ikon...'),

            Placeholder::make($name.'_preview')
                ->label('Preview Ikon')
                ->content(fn (Get $get) => view('menu::components.icon-preview', [
                    'icon' => $get($name),
                ])),
        ];
    }
}
