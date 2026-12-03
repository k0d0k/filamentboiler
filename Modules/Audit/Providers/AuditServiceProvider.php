<?php

namespace Modules\Audit\Providers;

use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->make(\Modules\Acl\Support\PermissionRegistry::class)
            ->register('audit', 'log', 'Audit Log', ['read', 'view', 'delete', 'export']);
    }
}
