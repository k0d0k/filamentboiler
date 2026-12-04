<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Modules\Acl\Models\Role;
use Modules\Core\Models\User;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;
use Tests\TestCase;

class MenuBuilderRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function user(): User
    {
        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super_admin',
            'scope' => 'central',
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $user->roles()->attach($role);

        return $user;
    }

    public function test_menu_builder_page_renders_for_authenticated_user(): void
    {
        $this->actingAs($this->user());

        $group = MenuGroup::create(['name' => 'Test Group', 'slug' => 'test', 'sort' => 1]);
        MenuItem::create([
            'menu_group_id' => $group->id,
            'label' => 'Dashboard',
            'route' => 'filament.admin.pages.dashboard',
            'type' => 'link',
            'sort' => 1,
        ]);

        $response = $this->get('/admin/menu-builder');

        $response->assertStatus(200);
        $response->assertSee('Struktur Menu');
        $response->assertSee('Tambah Menu');
        $response->assertSee('Dashboard');
        $response->assertSee('Test Group');
        $response->assertSee('Ubah');
        $response->assertSee('Hapus');

        // Dump key parts of the HTML for manual verification
        $content = $response->getContent();
        echo "\n--- PAGE TITLE CHECK ---\n";
        echo (str_contains($content, 'Struktur Menu') ? 'PASS' : 'FAIL') . ": Struktur Menu\n";
        echo (str_contains($content, 'Tambah Menu') ? 'PASS' : 'FAIL') . ": Tambah Menu\n";
        echo (str_contains($content, 'Test Group') ? 'PASS' : 'FAIL') . ": Test Group\n";
        echo (str_contains($content, 'Dashboard') ? 'PASS' : 'FAIL') . ": Dashboard\n";
        echo (str_contains($content, 'Ubah') ? 'PASS' : 'FAIL') . ": Ubah button\n";
        echo (str_contains($content, 'Hapus') ? 'PASS' : 'FAIL') . ": Hapus button\n";
        echo (str_contains($content, 'menu-node-badge') ? 'PASS' : 'FAIL') . ": Type badge\n";
        echo (str_contains($content, 'menu-tree-root') ? 'PASS' : 'FAIL') . ": Tree root\n";
        echo (str_contains($content, 'wire:model="nodeType"') ? 'PASS' : 'FAIL') . ": Type select\n";
        echo (str_contains($content, 'wire:model="label"') ? 'PASS' : 'FAIL') . ": Label input\n";
        echo (str_contains($content, 'wire:submit="saveNode"') ? 'PASS' : 'FAIL') . ": Form submit\n";
        echo "\n";
    }
}
