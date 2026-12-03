<?php

use Modules\Core\Support\ModuleManager;

if (! function_exists('module_path')) {
    /**
     * Absolute path to a module directory.
     */
    function module_path(string $module, string $path = ''): string
    {
        $base = app(ModuleManager::class)->path($module);

        return $path === '' ? $base : $base.'/'.ltrim($path, '/');
    }
}

if (! function_exists('module_namespace')) {
    /**
     * Root namespace of a module, e.g. "Modules\School".
     */
    function module_namespace(string $module): string
    {
        return app(ModuleManager::class)->namespace($module);
    }
}

if (! function_exists('current_tenant')) {
    /**
     * The currently resolved tenant, if any.
     */
    function current_tenant(): ?\Modules\Tenant\Models\Tenant
    {
        return app(\Modules\Tenant\Support\TenantManager::class)->current();
    }
}

if (! function_exists('app_skin')) {
    /**
     * Resolve the effective skin key for the current user / config default.
     */
    function app_skin(): string
    {
        $user = auth()->user();

        $skin = $user?->skin ?: config('appearance.default_skin', 'hijau');

        return array_key_exists($skin, config('appearance.skins', []))
            ? $skin
            : config('appearance.default_skin', 'hijau');
    }
}
