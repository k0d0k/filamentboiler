<?php

namespace Modules\Tenant\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Acl\Support\PermissionRegistry;
use Modules\Tenant\Console\ProvisionTenantCommand;
use Modules\Tenant\Support\TenantManager;
use Modules\Tenant\Support\TenantProvisioner;

class TenantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantManager::class);
        $this->app->singleton(TenantProvisioner::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([ProvisionTenantCommand::class]);
        }

        $this->app->make(PermissionRegistry::class)
            ->register('tenant', 'tenant', 'Tenant', ['create', 'read', 'update', 'delete', 'view', 'export']);
    }
}
