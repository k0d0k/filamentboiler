<?php

namespace Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\Support\ModuleManager;

/**
 * Bootstraps the modular monolith.
 *
 * Every module listed in config/modules.php is registered here as a Laravel
 * service provider, keeping the application a single deployable unit while
 * preserving clean module boundaries (PSR-4 + ServiceProvider).
 */
class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleManager::class, fn ($app) => new ModuleManager($app));

        $manager = $this->app->make(ModuleManager::class);

        foreach ($manager->providers() as $provider) {
            $this->app->register($provider);
        }
    }

    public function boot(): void
    {
        $manager = $this->app->make(ModuleManager::class);

        foreach ($manager->all() as $module) {
            // Shared translations: Modules/<Module>/Lang/<locale>/<file>.php
            $langPath = $manager->path($module).'/Lang';
            if (is_dir($langPath)) {
                $this->loadTranslationsFrom($langPath, strtolower($module));
            }

            // Shared views: Modules/<Module>/Resources/views
            $views = $manager->path($module).'/Resources/views';
            if (is_dir($views)) {
                $this->loadViewsFrom($views, strtolower($module));
            }
        }
    }
}
