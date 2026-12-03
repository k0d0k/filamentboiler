<?php

namespace Modules\Tenant\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Support\TenantManager;
use Modules\Tenant\Support\TenantProvisioner;

/**
 * Provision a tenant database on the queue (Redis in production).
 */
class ProvisionTenantJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(public int $tenantId) {}

    public function handle(TenantProvisioner $provisioner, TenantManager $manager): void
    {
        // Always provision from the central connection.
        $manager->disconnect();

        $tenant = Tenant::query()->findOrFail($this->tenantId);

        $provisioner->provision($tenant);
    }
}
