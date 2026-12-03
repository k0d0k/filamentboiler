<?php

/*
|--------------------------------------------------------------------------
| Multi-Tenancy
|--------------------------------------------------------------------------
|
| The application ships with a "central" database (super admin & operator)
| and one database per tenant (school). Tenants are provisioned on the fly:
| the database is created, migrated and seeded with the tenant roles and a
| default tenant administrator account.
|
*/

return [
    /*
    | Connection name that stores the central/landlord data.
    */
    'central_connection' => env('TENANCY_CENTRAL_CONNECTION', env('DB_CONNECTION', 'sqlite')),

    /*
    | Connection name that is registered at runtime for the active tenant.
    */
    'tenant_connection' => 'tenant',

    /*
    | Driver used to physically create tenant databases.
    | Supported: sqlite (a file per tenant), mysql, mariadb, pgsql.
    */
    'driver' => env('TENANCY_DB_DRIVER', 'sqlite'),

    /*
    | Prefix for tenant database names (mysql/pgsql) or file names (sqlite).
    */
    'prefix' => env('TENANCY_DB_PREFIX', 'tenant_'),

    /*
    | Folder that stores sqlite tenant databases.
    */
    'database_path' => database_path('tenants'),

    /*
    | Column on the tenants table used to resolve a tenant from the request host.
    */
    'domain_column' => 'domain',

    /*
    | When running locally you may not have real (sub)domains wired up. Enabling
    | this lets the middleware fall back to the first tenant / a session value.
    */
    'fallback' => env('TENANCY_FALLBACK', true),

    /*
    | Migrations that must run on every tenant database.
    | Module shared + tenant specific migration paths are resolved at runtime
    | by the TenantProvisioner, these are extra paths if you need them.
    */
    'migration_paths' => [],
];
