<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Support\TenantProvisioner;

/**
 * Creates a demo tenant and provisions it (new database + tenant roles + the
 * default tenant administrator) so the multi-tenancy flow can be explored
 * immediately after seeding.
 */
class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::updateOrCreate(
            ['slug' => 'demo'],
            [
                'name' => 'SMA Demo Nusantara',
                'database' => config('tenancy.prefix').'demo',
                'domain' => null,
                'admin_name' => 'Admin Demo',
                'admin_email' => 'admin@demo.test',
                'admin_username' => 'demo_admin',
            ],
        );

        if (! $tenant->isProvisioned()) {
            app(TenantProvisioner::class)->provision($tenant);
        }
    }
}
