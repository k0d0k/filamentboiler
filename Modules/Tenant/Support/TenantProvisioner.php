<?php

namespace Modules\Tenant\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Acl\Support\RbacProvisioner;
use Modules\Core\Models\User;
use Modules\Core\Support\ModuleManager;
use Modules\Tenant\Models\Tenant;

/**
 * Creates a tenant database, migrates it and seeds the tenant roles + a default
 * tenant administrator. This is the heart of the "create tenant -> provision"
 * workflow.
 */
class TenantProvisioner
{
    public function __construct(
        protected TenantManager $manager,
        protected ModuleManager $modules,
        protected RbacProvisioner $rbac,
    ) {}

    public function provision(Tenant $tenant): Tenant
    {
        $tenant->forceFill(['status' => 'provisioning'])->save();

        try {
            $this->createDatabase($tenant);
            $this->manager->connect($tenant);
            $this->migrate();
            $this->seed($tenant);

            $tenant->forceFill([
                'status' => 'active',
                'provisioned_at' => now(),
            ])->save();
        } catch (\Throwable $e) {
            $tenant->forceFill(['status' => 'failed'])->save();

            throw $e;
        } finally {
            $this->manager->disconnect();
        }

        return $tenant->refresh();
    }

    /**
     * Physically create the tenant database.
     */
    public function createDatabase(Tenant $tenant): void
    {
        $driver = config('tenancy.driver', 'sqlite');

        if ($driver === 'sqlite') {
            $path = $tenant->databasePath();

            if (! is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            if (! file_exists($path)) {
                touch($path);
            }

            return;
        }

        $name = $tenant->database;
        $charset = config('database.connections.'.config('database.default').'.charset', 'utf8mb4');
        $collation = config('database.connections.'.config('database.default').'.collation', 'utf8mb4_unicode_ci');

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::connection(config('database.default'))
                ->statement("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET {$charset} COLLATE {$collation}");
        } elseif ($driver === 'pgsql') {
            DB::connection(config('database.default'))
                ->statement("CREATE DATABASE \"{$name}\"");
        }
    }

    /**
     * Run every shared + tenant migration against the tenant connection.
     */
    protected function migrate(): void
    {
        Artisan::call('migrate', [
            '--database' => config('tenancy.tenant_connection'),
            '--path' => $this->migrationPaths(),
            '--realpath' => true,
            '--force' => true,
        ]);
    }

    /**
     * @return array<int, string>
     */
    public function migrationPaths(): array
    {
        // Shared migrations (Core) plus every module's database/migrations/tenant.
        $paths = [module_path('Core', 'database/migrations')];

        foreach ($this->modules->all() as $module) {
            $tenant = module_path($module, 'database/migrations/tenant');
            if (is_dir($tenant)) {
                $paths[] = $tenant;
            }
        }

        return array_values(array_filter($paths, 'is_dir'));
    }

    /**
     * Seed tenant roles, permissions and the default administrator.
     */
    protected function seed(Tenant $tenant): void
    {
        $this->rbac->syncPermissions();
        $this->rbac->seedTenantRoles();

        $username = $tenant->admin_username ?: Str::slug($tenant->slug).'_admin';

        $admin = User::updateOrCreate(
            ['email' => $tenant->admin_email ?: "admin@{$tenant->slug}.test"],
            [
                'name' => $tenant->admin_name ?: 'Tenant Administrator',
                'username' => $username,
                'password' => 'password',
                'is_active' => true,
                'tenant_id' => $tenant->getKey(),
            ],
        );

        $admin->syncRoles(['tenant_admin']);
    }
}
