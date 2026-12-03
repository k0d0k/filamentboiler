<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;

/**
 * Seeds the demo dynamic menu: a few switchable groups (the sidebar shows one
 * group at a time via the dropdown) each with links and a nested example.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $utama = $this->group('Utama', 'utama', 'o-home', 1);
        $this->item($utama, ['label' => 'Dashboard', 'route' => 'filament.admin.pages.dashboard', 'icon' => 'o-home', 'sort' => 1]);

        $administrasi = $this->group('Administrasi', 'administrasi', 'o-cog-6-tooth', 2);

        $menuDinamis = $this->item($administrasi, [
            'label' => 'Menu Dinamis', 'icon' => 'o-bars-3-bottom-left', 'sort' => 1,
            'permission' => 'menu.menu.read',
        ]);

        $this->item($administrasi, [
            'label' => 'Grup Menu', 'route' => 'filament.admin.resources.menu-groups.index',
            'icon' => 'o-folder', 'sort' => 1, 'parent_id' => $menuDinamis->getKey(),
        ]);

        $this->item($administrasi, [
            'label' => 'Item Menu', 'route' => 'filament.admin.resources.menu-items.index',
            'icon' => 'o-list-bullet', 'sort' => 2, 'parent_id' => $menuDinamis->getKey(),
        ]);

        $this->item($administrasi, [
            'label' => 'Penyusun Menu', 'route' => 'filament.admin.pages.menu-builder',
            'icon' => 'o-squares-2x2', 'sort' => 3, 'parent_id' => $menuDinamis->getKey(),
        ]);

        $this->item($administrasi, [
            'label' => 'Tenant', 'route' => 'filament.admin.resources.tenants.index',
            'icon' => 'o-building-office-2', 'sort' => 2, 'permission' => 'tenant.tenant.read',
        ]);

        $developer = $this->group('Developer', 'developer', 'o-wrench-screwdriver', 3);

        $this->item($developer, ['label' => 'CRUD Generator', 'route' => 'filament.admin.pages.crud-generator', 'icon' => 'o-wrench-screwdriver', 'sort' => 1]);
        $this->item($developer, ['label' => 'Report Generator', 'route' => 'filament.admin.pages.report-generator', 'icon' => 'o-presentation-chart-bar', 'sort' => 2]);
        $this->item($developer, ['label' => 'Server-Side Table', 'route' => 'filament.admin.pages.server-side-data-table', 'icon' => 'o-table-cells', 'sort' => 3]);
    }

    protected function group(string $name, string $slug, string $icon, int $sort): MenuGroup
    {
        return MenuGroup::updateOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'icon' => $icon, 'sort' => $sort, 'is_active' => true],
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function item(MenuGroup $group, array $attributes): MenuItem
    {
        return MenuItem::updateOrCreate(
            [
                'menu_group_id' => $group->getKey(),
                'label' => $attributes['label'],
                'parent_id' => $attributes['parent_id'] ?? null,
            ],
            array_merge(['type' => 'link', 'is_active' => true, 'target' => '_self'], $attributes),
        );
    }
}
