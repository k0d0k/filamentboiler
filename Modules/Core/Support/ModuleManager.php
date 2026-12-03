<?php

namespace Modules\Core\Support;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Resolves module metadata (paths, namespaces, providers, Filament discovery
 * directories) from config/modules.php. This is the single source of truth
 * used by the panel providers, the migration loader and the CRUD generator.
 */
class ModuleManager
{
    /** @var array<int, string>|null */
    protected ?array $resolved = null;

    public function __construct(protected Application $app) {}

    /**
     * Enabled module names, e.g. ['Core', 'Acl', ...].
     *
     * @return array<int, string>
     */
    public function all(): array
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        $configured = config('modules.enabled', []);

        return $this->resolved = array_values(array_filter(
            $configured,
            fn (string $module) => is_dir($this->path($module)),
        ));
    }

    /**
     * Absolute path to a module root directory.
     */
    public function path(string $module): string
    {
        return rtrim(config('modules.path', base_path('Modules')), '/').'/'.Str::studly($module);
    }

    /**
     * Root namespace for a module, e.g. "Modules\Acl".
     */
    public function namespace(string $module): string
    {
        return 'Modules\\'.Str::studly($module);
    }

    /**
     * Fully qualified ServiceProvider class for every enabled module.
     *
     * @return array<int, class-string>
     */
    public function providers(): array
    {
        return array_values(array_filter(array_map(function (string $module): ?string {
            $class = $this->namespace($module).'\\Providers\\'.Str::studly($module).'ServiceProvider';

            return class_exists($class) ? $class : null;
        }, $this->all())));
    }

    /**
     * Filament component discovery map: namespace => path.
     *
     * @return array<string, string>
     */
    public function filamentPaths(): array
    {
        $paths = [];

        foreach ($this->all() as $module) {
            $base = $this->path($module).'/Filament';
            if (! is_dir($base)) {
                continue;
            }

            foreach (['Resources', 'Pages', 'Widgets', 'Clusters'] as $type) {
                if (is_dir($base.'/'.$type)) {
                    $paths[$type][] = [
                        'path' => $base.'/'.$type,
                        'namespace' => $this->namespace($module).'\\Filament\\'.$type,
                    ];
                }
            }
        }

        return $paths;
    }

    /**
     * Paths (relative to a module) that contain migrations. Used by the
     * TenantProvisioner to know which migrations must run on tenant DBs.
     *
     * @return array<int, string>
     */
    public function migrationPaths(string $module): array
    {
        return array_values(array_filter([
            $this->path($module).'/database/migrations',
            $this->path($module).'/database/migrations/tenant',
        ], 'is_dir'));
    }

    /**
     * Assert that a module exists and return its path.
     */
    public function pathOrFail(string $module): string
    {
        $path = $this->path($module);

        if (! is_dir($path)) {
            throw new RuntimeException("Module [{$module}] does not exist at [{$path}].");
        }

        return $path;
    }

    /**
     * Make a module directory structure (used by the CRUD generator).
     *
     * @param  array<int, string>  $directories
     */
    public function makeDirectories(string $module, array $directories): void
    {
        foreach ($directories as $directory) {
            $full = $this->pathOrFail($module).'/'.trim($directory, '/');

            if (! is_dir($full)) {
                mkdir($full, 0755, true);
            }
        }
    }
}
