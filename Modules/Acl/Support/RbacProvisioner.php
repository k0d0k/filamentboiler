<?php

namespace Modules\Acl\Support;

use Modules\Acl\Models\Permission;
use Modules\Acl\Models\Role;

/**
 * Materialises permissions and the default role sets for both the central and
 * tenant databases. Used by the database seeder and the tenant provisioner so
 * the exact same RBAC shape is guaranteed everywhere.
 */
class RbacProvisioner
{
    public function __construct(protected PermissionRegistry $registry) {}

    /**
     * Sync every registered permission into the permissions table.
     */
    public function syncPermissions(): void
    {
        foreach ($this->registry->slugs() as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                ['name' => $permission['name'], 'group' => $permission['group']],
            );
        }
    }

    /**
     * Central roles: Super Admin (all) & Operator (read/export + audit).
     */
    public function seedCentralRoles(): void
    {
        $all = Permission::query()->pluck('id')->all();
        $operatorSlugs = $this->registry->slugs()
            ->filter(fn (array $p) => \Illuminate\Support\Str::endsWith($p['slug'], ['.read', '.view', '.export', '.update']))
            ->pluck('slug');

        $operator = $this->role('super_admin', 'Super Admin', 'central');
        $operator->permissions()->sync($all);

        $operatorRole = $this->role('operator', 'Operator', 'central');
        $operatorRole->permissions()->sync(
            Permission::query()->whereIn('slug', $operatorSlugs)->pluck('id')->all()
        );
    }

    /**
     * Tenant roles. Tenant Admin receives every permission, the rest get a
     * sensible starting point that admins can refine through the UI.
     */
    public function seedTenantRoles(): void
    {
        $all = Permission::query()->pluck('id')->all();

        $definitions = [
            'tenant_admin' => ['Tenant Admin', $all],
            'management' => ['Manajemen', $all],
            'headmaster' => ['Kepala Sekolah', $this->slugsFor(['.read', '.view', '.export'])],
            'teacher' => ['Guru', $this->slugsFor(['.read', '.view', '.update'])],
            'picket_officer' => ['Petugas Piket', $this->slugsFor(['.read', '.view', '.create'])],
            'dormitory' => ['Asrama', $this->slugsFor(['.read', '.view'])],
            'security' => ['Keamanan', $this->slugsFor(['.read', '.view'])],
            'parent' => ['Orang Tua', $this->slugsFor(['.read', '.view'])],
            'student' => ['Siswa', $this->slugsFor(['.read', '.view'])],
        ];

        foreach ($definitions as $slug => [$name, $permissions]) {
            $this->role($slug, $name, 'tenant')->permissions()->sync($permissions);
        }
    }

    /**
     * @param  array<int, string>  $suffixes
     * @return array<int, int>
     */
    protected function slugsFor(array $suffixes): array
    {
        $slugs = $this->registry->slugs()
            ->filter(fn (array $p) => \Illuminate\Support\Str::endsWith($p['slug'], $suffixes))
            ->pluck('slug');

        return Permission::query()->whereIn('slug', $slugs)->pluck('id')->all();
    }

    public function role(string $slug, string $name, string $scope): Role
    {
        return Role::updateOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'scope' => $scope, 'guard_name' => 'web', 'is_system' => true],
        );
    }
}
