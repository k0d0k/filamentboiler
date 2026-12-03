<?php

namespace Modules\Menu\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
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

        // The group dropdown sits at the top of the sidebar so items are never
        // collapsed into accordions.
        FilamentView::registerRenderHook(
            PanelsRenderHook::SIDEBAR_NAV_START,
            fn (): string => view('menu::sidebar.group-switcher')->render(),
        );
    }
}
