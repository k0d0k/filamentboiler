<?php

namespace Tests\Feature;

use Filament\Navigation\NavigationBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Modules\Menu\Support\MenuBuilder;
use Tests\TestCase;

class MenuBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_the_navigation_builder_when_no_menu_groups_exist(): void
    {
        $builder = new NavigationBuilder;

        $result = app(MenuBuilder::class)->build($builder);

        $this->assertSame($builder, $result);
    }

    public function test_it_builds_a_collapsible_group_for_every_active_menu_group(): void
    {
        $now = now();

        $utamaId = DB::table('menu_groups')->insertGetId([
            'name' => 'Utama', 'slug' => 'utama', 'icon' => 'o-home',
            'sort' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
        ]);

        $developerId = DB::table('menu_groups')->insertGetId([
            'name' => 'Developer', 'slug' => 'developer', 'icon' => 'o-wrench-screwdriver',
            'sort' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
        ]);

        DB::table('menu_items')->insert([
            [
                'menu_group_id' => $utamaId, 'label' => 'Dashboard',
                'route' => 'filament.admin.pages.dashboard', 'type' => 'link',
                'sort' => 1, 'is_active' => true, 'target' => '_self',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'menu_group_id' => $developerId, 'label' => 'CRUD Generator',
                'route' => 'filament.admin.pages.crud-generator', 'type' => 'link',
                'sort' => 1, 'is_active' => true, 'target' => '_self',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $groups = app(MenuBuilder::class)->build(new NavigationBuilder)->getNavigation();

        $this->assertCount(2, $groups);
        $this->assertSame('Utama', $groups[0]->getLabel());
        $this->assertTrue($groups[0]->isCollapsible());
        $this->assertCount(1, $groups[0]->getItems());
        $this->assertSame('Dashboard', $groups[0]->getItems()[0]->getLabel());
        $this->assertSame('Developer', $groups[1]->getLabel());
    }
}
