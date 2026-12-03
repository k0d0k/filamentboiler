<?php

namespace Modules\Acl\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;
use Modules\Acl\Models\Role;

trait HasRoles
{
    /**
     * Roles assigned to the model (stored in the shared model_has_roles pivot).
     */
    public function roles(): MorphToMany
    {
        return $this->morphToMany(Role::class, 'model', 'model_has_roles', 'model_id', 'role_id')
            ->withTimestamps();
    }

    public function assignRole(string|Role|array $roles): static
    {
        $ids = collect(is_array($roles) ? $roles : [$roles])
            ->map(fn ($role) => $role instanceof Role ? $role->getKey() : Role::where('slug', $role)->value('id'))
            ->filter()
            ->all();

        $this->roles()->syncWithoutDetaching($ids);
        $this->unsetRelation('roles');

        return $this;
    }

    public function syncRoles(array $roles): static
    {
        $ids = collect($roles)
            ->map(fn ($role) => $role instanceof Role ? $role->getKey() : Role::where('slug', $role)->value('id'))
            ->filter()
            ->all();

        $this->roles()->sync($ids);
        $this->unsetRelation('roles');

        return $this;
    }

    public function removeRole(string|Role $role): static
    {
        $id = $role instanceof Role ? $role->getKey() : Role::where('slug', $role)->value('id');

        if ($id) {
            $this->roles()->detach($id);
            $this->unsetRelation('roles');
        }

        return $this;
    }

    public function roleSlugs(): Collection
    {
        return $this->roles->pluck('slug');
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles->pluck('slug')->intersect($slugs)->isNotEmpty();
    }

    public function hasAllRoles(array $slugs): bool
    {
        return collect($slugs)->every(fn (string $slug) => $this->hasRole($slug));
    }
}
