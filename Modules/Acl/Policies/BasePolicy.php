<?php

namespace Modules\Acl\Policies;

use Modules\Core\Models\User;

/**
 * Base policy implementing the standard CRUD + View + Export abilities on top
 * of the permission slugs (module.resource.action).
 *
 * Concrete policies only need to declare `$module` and `$resource`.
 */
abstract class BasePolicy
{
    protected string $module = '';

    protected string $resource = '';

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'read');
    }

    public function view(User $user, $model = null): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, $model = null): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, $model = null): bool
    {
        return $this->allows($user, 'delete');
    }

    public function deleteAny(User $user): bool
    {
        return $this->allows($user, 'delete');
    }

    public function restore(User $user, $model = null): bool
    {
        return $this->allows($user, 'update');
    }

    public function forceDelete(User $user, $model = null): bool
    {
        return $this->allows($user, 'delete');
    }

    public function export(User $user): bool
    {
        return $this->allows($user, 'export');
    }

    public function import(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    protected function allows(User $user, string $action): bool
    {
        if ($this->module === '' || $this->resource === '') {
            return false;
        }

        return $user->hasPermissionTo("{$this->module}.{$this->resource}.{$action}");
    }

    /**
     * Convenience factory used by modules to register a policy for a model.
     */
    public static function slug(string $module, string $resource): string
    {
        return "{$module}.{$resource}";
    }
}
