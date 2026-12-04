<?php

namespace Modules\Menu\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Acl\Support\PermissionRegistry;
use Modules\Menu\Support\MenuBuilder;

class MenuServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MenuBuilder::class);
    }

    public function boot(): void
    {
        $this->app->make(PermissionRegistry::class)
            ->register('menu', 'menu', 'Menu Dinamis');
    }
}
