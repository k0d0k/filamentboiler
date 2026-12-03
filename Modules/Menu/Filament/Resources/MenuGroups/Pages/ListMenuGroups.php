<?php

namespace Modules\Menu\Filament\Resources\MenuGroups\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Modules\Menu\Filament\Resources\MenuGroupResource;

class ListMenuGroups extends ListRecords
{
    protected static string $resource = MenuGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
