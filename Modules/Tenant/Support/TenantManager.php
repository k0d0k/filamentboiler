<?php

namespace Modules\Tenant\Support;

use Illuminate\Support\Facades\DB;
use Modules\Tenant\Models\Tenant;

/**
 * Keeps track of the active tenant and swaps the default DB connection to the
 * tenant database for the duration of the request.
 */
class TenantManager
{
    protected ?Tenant $current = null;

    public function current(): ?Tenant
    {
        return $this->current;
    }

    public function setCurrent(?Tenant $tenant): void
    {
        $this->current = $tenant;
    }

    /**
     * Register the tenant connection and make it the default connection.
     */
    public function connect(Tenant $tenant): void
    {
        $this->current = $tenant;

        config(['database.connections.tenant' => $this->connectionConfig($tenant)]);

        DB::purge('tenant');
        DB::setDefaultConnection('tenant');
    }

    /**
     * Revert to the central connection.
     */
    public function disconnect(): void
    {
        $this->current = null;

        DB::purge('tenant');
        DB::setDefaultConnection(config('tenancy.central_connection', config('database.default')));
    }

    /**
     * Laravel connection array for a tenant database.
     */
    public function connectionConfig(Tenant $tenant): array
    {
        $driver = config('tenancy.driver', 'sqlite');

        if ($driver === 'sqlite') {
            return [
                'driver' => 'sqlite',
                'database' => $tenant->databasePath(),
                'prefix' => '',
                'foreign_key_constraints' => true,
            ];
        }

        // mysql / mariadb / pgsql share the central credentials but a different DB name.
        $base = config('database.connections.'.config('database.default'), []);

        return array_merge($base, [
            'database' => $tenant->database,
        ]);
    }
}
