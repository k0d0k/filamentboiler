<?php

namespace App\Providers\Filament\Concerns;

use Filament\Panel;
use Modules\Core\Support\ModuleManager;

/**
 * Wires every module's Filament Resources / Pages / Widgets into a panel, so a
 * module only has to drop files into Modules/<Name>/Filament and they show up.
 */
trait ConfiguresPanel
{
    protected function discoverModules(Panel $panel): Panel
    {
        $paths = app(ModuleManager::class)->filamentPaths();

        foreach ($paths['Resources'] ?? [] as $resource) {
            $panel->discoverResources(in: $resource['path'], for: $resource['namespace']);
        }

        foreach ($paths['Pages'] ?? [] as $page) {
            $panel->discoverPages(in: $page['path'], for: $page['namespace']);
        }

        foreach ($paths['Widgets'] ?? [] as $widget) {
            $panel->discoverWidgets(in: $widget['path'], for: $widget['namespace']);
        }

        foreach ($paths['Clusters'] ?? [] as $cluster) {
            $panel->discoverClusters(in: $cluster['path'], for: $cluster['namespace']);
        }

        return $panel;
    }
}
