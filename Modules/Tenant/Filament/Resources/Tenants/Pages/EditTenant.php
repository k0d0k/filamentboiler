<?php

namespace Modules\Tenant\Filament\Resources\Tenants\Pages;

use Filament\Resources\Pages\EditRecord;
use Modules\Tenant\Filament\Resources\TenantResource;

class EditTenant extends EditRecord
{
    protected static string $resource = TenantResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Keep the database name in sync with the slug on edit.
        $data['database'] = config('tenancy.prefix').$data['slug'];

        return $data;
    }
}
