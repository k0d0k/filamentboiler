<?php

namespace Modules\Core\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\Core\Support\ModuleManager;

/**
 * Core module: shared foundation (users, settings, module registry).
 */
class CoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Expose the central connection under a stable alias ("central") so the
        // Tenant model always reads from the landlord DB, whatever the active
        // (possibly tenant) default connection is.
        $central = config('tenancy.central_connection', config('database.default'));
        config(['database.connections.central' => config("database.connections.{$central}")]);
    }

    public function boot(): void
    {
        /** @var ModuleManager $modules */
        $modules = $this->app->make(ModuleManager::class);

        // Shared migrations run on BOTH the central DB and every tenant DB.
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->app->make(\Modules\Acl\Support\PermissionRegistry::class)
            ->register('core', 'user', 'User');

        Blade::directive('skin', fn (string $expression) => "<?php echo Modules\\Core\\Support\\Skin::css({$expression}); ?>");
    }
}
