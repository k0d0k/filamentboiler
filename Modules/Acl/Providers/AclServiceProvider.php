<?php

namespace Modules\Acl\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Acl\Support\PermissionRegistry;
use Modules\Acl\Support\RbacProvisioner;

class AclServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PermissionRegistry::class, fn () => new PermissionRegistry());
        $this->app->singleton(RbacProvisioner::class);
    }

    public function boot(): void
    {
        /*
         * Super admins bypass every gate/policy.
         * Any dotted ability is treated as a permission slug
         * (module.resource.action) so `$user->can('school.student.create')`
         * works everywhere without registering a gate per permission.
         */
        Gate::before(function ($user, string $ability) {
            if (! method_exists($user, 'hasRole')) {
                return null;
            }

            if ($user->hasRole('super_admin')) {
                return true;
            }

            if (str_contains($ability, '.') && method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo($ability)) {
                return true;
            }

            return null;
        });

        $registry = $this->app->make(PermissionRegistry::class);
        $registry->register('acl', 'role', 'Role');
        $registry->register('acl', 'permission', 'Permission', ['read', 'view', 'update', 'export']);
    }
}
