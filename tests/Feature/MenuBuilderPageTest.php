<?php

namespace Tests\Feature;

use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Core\Models\User;
use Modules\Menu\Filament\Pages\MenuBuilder;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;
use Tests\TestCase;

class MenuBuilderPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->actingAs(User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'is_active' => true,
        ]));
    }

    public function test_it_renders_the_builder_page(): void
    {
        Livewire::test(MenuBuilder::class)->assertOk();
    }

    public function test_it_creates_a_group_and_an_item_through_actions(): void
    {
        Livewire::test(MenuBuilder::class)
            ->callAction('createGroup', data: [
                'name' => 'Utama',
                'slug' => 'utama',
                'sort' => 1,
                'is_active' => true,
            ])
            ->assertHasNoActionErrors();

        $group = MenuGroup::query()->where('slug', 'utama')->firstOrFail();

        Livewire::test(MenuBuilder::class)
            ->callAction('createItem', data: [
                'menu_group_id' => $group->getKey(),
                'label' => 'Dashboard',
                'type' => 'link',
                'target' => '_self',
                'is_active' => true,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('menu_items', ['label' => 'Dashboard']);
    }

    public function test_it_edits_and_deletes_an_item(): void
    {
        $group = MenuGroup::query()->create(['name' => 'Utama', 'slug' => 'utama', 'sort' => 1, 'is_active' => true]);
        $item = MenuItem::query()->create([
            'menu_group_id' => $group->getKey(), 'label' => 'Lama', 'type' => 'link', 'sort' => 1, 'is_active' => true,
        ]);

        Livewire::test(MenuBuilder::class)
            ->callAction('editItem', data: [
                'menu_group_id' => $group->getKey(),
                'label' => 'Baru',
                'type' => 'link',
                'target' => '_self',
                'is_active' => true,
            ], arguments: ['id' => $item->getKey()])
            ->assertHasNoActionErrors();

        $this->assertSame('Baru', $item->fresh()->label);

        Livewire::test(MenuBuilder::class)
            ->callAction('deleteItem', arguments: ['id' => $item->getKey()]);

        $this->assertDatabaseMissing('menu_items', ['id' => $item->getKey()]);
    }
}
