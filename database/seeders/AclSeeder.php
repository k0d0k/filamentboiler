<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Acl\Support\RbacProvisioner;
use Modules\Core\Models\User;

/**
 * Syncs permissions, seeds the central roles and creates the demo central
 * accounts (Super Admin & Operator).
 */
class AclSeeder extends Seeder
{
    public function run(): void
    {
        $rbac = app(RbacProvisioner::class);

        $rbac->syncPermissions();
        $rbac->seedCentralRoles();

        $superAdmin = $this->user('Super Admin', 'admin@lbacloud.test', 'admin');
        $superAdmin->syncRoles(['super_admin']);

        $operator = $this->user('Operator', 'operator@lbacloud.test', 'operator');
        $operator->syncRoles(['operator']);
    }

    protected function user(string $name, string $email, string $username): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'username' => $username,
                'password' => 'password',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
