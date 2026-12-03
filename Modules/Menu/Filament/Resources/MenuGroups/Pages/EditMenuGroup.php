<?php

namespace Modules\Menu\Filament\Resources\MenuGroups\Pages;

use Filament\Resources\Pages\EditRecord;
use Modules\Menu\Filament\Resources\MenuGroupResource;

class EditMenuGroup extends EditRecord
{
    protected static string $resource = MenuGroupResource::class;
}
