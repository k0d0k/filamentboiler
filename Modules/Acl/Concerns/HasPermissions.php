<?php

namespace Modules\Acl\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;
use Modules\Acl\Models\Permission;

trait HasPermissions
{
    public function permissions(): MorphToMany
    {
        return $this->morphToMany(Permission::class, 'model', 'model_has_permissions', 'model_id', 'permission_id')
            ->withTimestamps();
    }

    /**
     * Permissions granted directly to the user plus every permission coming
     * from the roles currently assigned.
     */
    public function allPermissions(): Collection
    {
        $direct = $this->permissions()->pluck('slug');

        $viaRoles = $this->roles()
            ->with('permissions')
            ->get()
            ->flatMap(fn ($role) => $role->permissions->pluck('slug'));

        return $direct->merge($viaRoles)->unique()->values();
    }

    public function hasPermissionTo(string $slug): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return $this->allPermissions()->contains($slug);
    }

    public function hasAnyPermission(array $slugs): bool
    {
        return $this->allPermissions()->intersect($slugs)->isNotEmpty();
    }

    public function givePermissionTo(string|Permission $permission): static
    {
        $id = $permission instanceof Permission ? $permission->getKey() : Permission::where('slug', $permission)->value('id');

        if ($id) {
            $this->permissions()->syncWithoutDetaching([$id]);
            $this->unsetRelation('permissions');
        }

        return $this;
    }
}
