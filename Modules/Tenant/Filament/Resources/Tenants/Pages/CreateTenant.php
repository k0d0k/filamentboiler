<?php

namespace Modules\Tenant\Filament\Resources\Tenants\Pages;

use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Modules\Tenant\Filament\Resources\TenantResource;
use Modules\Tenant\Jobs\ProvisionTenantJob;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    /**
     * Derive the tenant database name from the slug before saving so the
     * provisioner knows where to build the schema.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['database'] = config('tenancy.prefix').$data['slug'];
        $data['status'] = 'provisioning';

        return $data;
    }

    /**
     * As soon as a tenant is created, a new database and its tenant
     * administrator account are provisioned on the queue.
     */
    protected function afterCreate(): void
    {
        ProvisionTenantJob::dispatch($this->record->getKey());

        Notification::make()
            ->title('Tenant dibuat')
            ->body('Database tenant & akun admin sedang diprovisioning di background.')
            ->success()
            ->send();
    }
}
