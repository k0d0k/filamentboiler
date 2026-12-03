<?php

namespace Modules\Menu\Filament\Resources\MenuGroups\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Menu\Filament\Resources\MenuGroupResource;

class CreateMenuGroup extends CreateRecord
{
    protected static string $resource = MenuGroupResource::class;
}
