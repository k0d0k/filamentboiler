<?php

namespace Modules\Acl\Support;

use Illuminate\Support\Collection;

/**
 * Declarative registry of every resource that exposes permissions. Modules
 * register their resources in their service provider, then the
 * `acl:sync-permissions` command / seeder materialises the slugs in the DB.
 */
class PermissionRegistry
{
    /** @var array<string, array{module: string, resource: string, label: string, actions: array<int, string>}> */
    protected array $resources = [];

    public function register(string $module, string $resource, string $label, array $actions = ['create', 'read', 'update', 'delete', 'view', 'export']): void
    {
        $this->resources[$module.'.'.$resource] = compact('module', 'resource', 'label', 'actions');
    }

    /**
     * @return array<string, array{module: string, resource: string, label: string, actions: array<int, string>}>
     */
    public function all(): array
    {
        return $this->resources;
    }

    /**
     * Flatten into a list of slugs, e.g. "school.student.create".
     *
     * @return Collection<int, array{slug: string, name: string, group: string}>
     */
    public function slugs(): Collection
    {
        return collect($this->resources)->flatMap(function (array $meta) {
            return collect($meta['actions'])->map(fn (string $action) => [
                'slug' => $meta['module'].'.'.$meta['resource'].'.'.$action,
                'name' => ucfirst($action).' '.$meta['label'],
                'group' => $meta['module'],
            ]);
        })->values();
    }
}
