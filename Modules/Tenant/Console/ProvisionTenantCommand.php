<?php

namespace Modules\Tenant\Console;

use Illuminate\Console\Command;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Support\TenantProvisioner;

class ProvisionTenantCommand extends Command
{
    protected $signature = 'tenant:provision {tenant? : Tenant id or slug} {--all : Provision every tenant}';

    protected $description = 'Create + migrate + seed one or every tenant database';

    public function handle(TenantProvisioner $provisioner): int
    {
        $tenants = $this->option('all')
            ? Tenant::all()
            : Tenant::query()
                ->when($this->argument('tenant'), function ($q, $value) {
                    $q->where('id', $value)->orWhere('slug', $value);
                })
                ->get();

        if ($tenants->isEmpty()) {
            $this->error('No tenant matched.');

            return self::FAILURE;
        }

        foreach ($tenants as $tenant) {
            $this->info("Provisioning [{$tenant->name}]...");
            $provisioner->provision($tenant);
            $this->info("  -> {$tenant->status} ({$tenant->database})");
        }

        return self::SUCCESS;
    }
}
