<?php

namespace Modules\Menu\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;

/**
 * Nested, drag-and-drop menu builder. The tree is rendered server-side and
 * reordered client-side with native HTML5 drag events (no external library);
 * the resulting structure is persisted back through a single Livewire call.
 */
class MenuBuilder extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBarsArrowDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Dinamis';

    protected static ?string $navigationLabel = 'Penyusun Menu';

    protected static ?int $navigationSort = 3;

    protected string $view = 'menu::pages.menu-builder';

    public ?int $groupId = null;

    public function mount(): void
    {
        $this->groupId = MenuGroup::query()->orderBy('sort')->value('id');
    }

    /**
     * @return array<string, mixed>
     */
    public function getViewData(): array
    {
        return [
            'groups' => MenuGroup::query()->orderBy('sort')->get(),
            'tree' => $this->tree(),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function tree(): array
    {
        if (! $this->groupId) {
            return [];
        }

        return $this->branch(
            MenuItem::query()
                ->where('menu_group_id', $this->groupId)
                ->orderBy('sort')
                ->get(),
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<int, MenuItem>  $items
     * @return array<int, array<string, mixed>>
     */
    protected function branch($items, ?int $parentId = null): array
    {
        return $items
            ->where('parent_id', $parentId)
            ->map(fn (MenuItem $item): array => [
                'id' => $item->getKey(),
                'label' => $item->label,
                'icon' => $item->icon,
                'is_active' => (bool) $item->is_active,
                'children' => $this->branch($items, $item->getKey()),
            ])
            ->values()
            ->all();
    }

    /**
     * Persist the (possibly re-parented) nested structure.
     *
     * @param  array<int, array{id: int, children?: array}>  $nodes
     */
    public function saveTree(array $nodes, ?int $parentId = null): void
    {
        $sort = 0;
        $this->persist($nodes, $parentId, $sort);

        Notification::make()
            ->title('Susunan menu tersimpan')
            ->success()
            ->send();
    }

    /**
     * @param  array<int, array{id: int, children?: array}>  $nodes
     */
    protected function persist(array $nodes, ?int $parentId, int &$sort): void
    {
        foreach ($nodes as $node) {
            if (! isset($node['id'])) {
                continue;
            }

            $sort++;

            MenuItem::query()->whereKey($node['id'])->update([
                'parent_id' => $parentId,
                'sort' => $sort,
            ]);

            if (! empty($node['children'])) {
                $this->persist($node['children'], (int) $node['id'], $sort);
            }
        }
    }
}
