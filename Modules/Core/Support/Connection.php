<?php

namespace Modules\Core\Support;

use Illuminate\Support\Facades\DB;
use Modules\Tenant\Support\TenantManager;

/**
 * Resolves which database connection a model should use. When a tenant has
 * been initialised for the current request we route to the tenant connection,
 * otherwise we fall back to the configured default (the central DB).
 */
class Connection
{
    public static function resolve(): ?string
    {
        try {
            $manager = app(TenantManager::class);

            if ($manager->current() !== null) {
                return config('tenancy.tenant_connection', 'tenant');
            }
        } catch (\Throwable) {
            // Container not ready (e.g. during config caching) - ignore.
        }

        return config('tenancy.central_connection', config('database.default'));
    }

    /**
     * Run a callback against the central connection regardless of the active
     * tenant. Useful for cross-cutting concerns such as the tenants table.
     */
    public static function onCentral(callable $callback)
    {
        $previous = DB::getDefaultConnection();

        DB::setDefaultConnection(config('tenancy.central_connection', config('database.default')));

        try {
            return $callback();
        } finally {
            DB::setDefaultConnection($previous);
        }
    }
}
