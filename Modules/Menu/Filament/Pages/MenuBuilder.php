<?php

namespace Modules\Menu\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rule;
use Modules\Acl\Models\Permission;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;
use Modules\Menu\Support\IconLibrary;

/**
 * Unified menu builder: a single page that manages menu groups and menu items
 * through a drag-and-drop tree (left) and an add/edit form (right).
 */
class MenuBuilder extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBarsArrowDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Dinamis';

    protected static ?string $navigationLabel = 'Penyusun Menu';

    protected static ?int $navigationSort = 1;

    protected string $view = 'menu::pages.menu-builder';

    // --- Form state -----------------------------------------------------
    public string $formMode = 'create';          // create | edit
    public ?int $editingId = null;
    public string $editingType = 'item';         // item | group

    public string $nodeType = 'link';            // group | link | header | divider
    public string $label = '';
    public string $name = '';
    public string $groupSlug = '';
    public ?string $icon = null;
    public ?string $route = null;
    public ?string $url = null;
    public string $target = '_self';
    public ?string $permission = null;
    public ?int $parentId = null;
    public int $sort = 0;
    public bool $isActive = true;

    public function getViewData(): array
    {
        return [
            'tree' => $this->tree(),
            'permissions' => Permission::query()->orderBy('slug')->pluck('name', 'slug'),
            'icons' => IconLibrary::outlined(),
            'parentOptions' => $this->parentOptions(),
        ];
    }

    // --- Tree -----------------------------------------------------------

    /**
     * Build a combined tree: groups as top-level nodes, items nested below.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function tree(): array
    {
        $groups = MenuGroup::query()->orderBy('sort')->get();
        $items = MenuItem::query()->orderBy('sort')->get();

        return $groups->map(function (MenuGroup $group) use ($items): array {
            $groupItems = $items->where('menu_group_id', $group->getKey());

            return [
                'id' => $group->getKey(),
                'node_type' => 'group',
                'label' => $group->name,
                'slug' => $group->slug,
                'icon' => $group->icon,
                'route' => null,
                'is_active' => (bool) $group->is_active,
                'children' => $this->branch($groupItems, null),
            ];
        })->values()->all();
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
                'node_type' => $item->type,
                'label' => $item->label,
                'slug' => null,
                'icon' => $item->icon,
                'route' => $item->route,
                'is_active' => (bool) $item->is_active,
                'children' => $this->branch($items, $item->getKey()),
            ])
            ->values()
            ->all();
    }

    /**
     * Flat list of possible parents for the "Parent" select (groups + top-level items).
     *
     * @return array<int, array{id: int, type: string, label: string}>
     */
    protected function parentOptions(): array
    {
        $options = [];

        foreach (MenuGroup::query()->orderBy('sort')->get() as $group) {
            $options[] = [
                'id' => $group->getKey(),
                'type' => 'group',
                'label' => $group->name,
            ];
        }

        foreach (MenuItem::query()->whereNull('parent_id')->orderBy('sort')->get() as $item) {
            $options[] = [
                'id' => $item->getKey(),
                'type' => 'item',
                'label' => $item->label,
            ];
        }

        return $options;
    }

    // --- Drag & drop persist -------------------------------------------

    /**
     * Persist the (possibly re-parented) nested structure.
     *
     * @param  array<int, array{id: int, node_type: string, children?: array}>  $nodes
     */
    public function saveTree(array $nodes): void
    {
        $sort = 0;
        $this->persist($nodes, null, null, $sort);

        Notification::make()
            ->title('Susunan menu tersimpan')
            ->success()
            ->send();
    }

    /**
     * @param  array<int, array{id: int, node_type: string, children?: array}>  $nodes
     */
    protected function persist(array $nodes, ?int $parentId, ?int $groupId, int &$sort): void
    {
        foreach ($nodes as $node) {
            if (! isset($node['id'], $node['node_type'])) {
                continue;
            }

            $sort++;

            if ($node['node_type'] === 'group') {
                MenuGroup::query()->whereKey($node['id'])->update(['sort' => $sort]);

                if (! empty($node['children'])) {
                    $this->persist($node['children'], null, (int) $node['id'], $sort);
                }
            } else {
                MenuItem::query()->whereKey($node['id'])->update([
                    'parent_id' => $parentId,
                    'menu_group_id' => $groupId,
                    'sort' => $sort,
                ]);

                if (! empty($node['children'])) {
                    $this->persist($node['children'], (int) $node['id'], $groupId, $sort);
                }
            }
        }
    }

    // --- Form actions ---------------------------------------------------

    public function resetForm(): void
    {
        $this->formMode = 'create';
        $this->editingId = null;
        $this->editingType = 'item';
        $this->nodeType = 'link';
        $this->label = '';
        $this->name = '';
        $this->groupSlug = '';
        $this->icon = null;
        $this->route = null;
        $this->url = null;
        $this->target = '_self';
        $this->permission = null;
        $this->parentId = null;
        $this->sort = 0;
        $this->isActive = true;
    }

    /**
     * Load a node (group or item) into the form for editing.
     */
    public function editNode(int $id, string $type): void
    {
        $this->formMode = 'edit';
        $this->editingId = $id;
        $this->editingType = $type;

        if ($type === 'group') {
            $group = MenuGroup::query()->findOrFail($id);
            $this->nodeType = 'group';
            $this->name = $group->name;
            $this->groupSlug = $group->slug;
            $this->icon = $group->icon;
            $this->sort = $group->sort;
            $this->isActive = (bool) $group->is_active;
        } else {
            $item = MenuItem::query()->findOrFail($id);
            $this->nodeType = $item->type;
            $this->label = $item->label;
            $this->icon = $item->icon;
            $this->route = $item->route;
            $this->url = $item->url;
            $this->target = $item->target ?? '_self';
            $this->permission = $item->permission;
            $this->parentId = $item->parent_id ?? $item->menu_group_id;
            $this->sort = $item->sort;
            $this->isActive = (bool) $item->is_active;
        }
    }

    public function saveNode(): void
    {
        if ($this->nodeType === 'group') {
            $this->saveGroup();
        } else {
            $this->saveItem();
        }
    }

    protected function saveGroup(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'groupSlug' => ['required', 'string', 'max:255', Rule::unique('menu_groups', 'slug')->ignore($this->editingId)],
            'icon' => ['nullable', 'string'],
            'sort' => ['required', 'integer', 'min:0'],
            'isActive' => ['required', 'boolean'],
        ]);

        MenuGroup::query()->updateOrCreate(
            ['id' => $this->editingId],
            [
                'name' => $data['name'],
                'slug' => $data['groupSlug'],
                'icon' => $data['icon'],
                'sort' => $data['sort'],
                'is_active' => $data['isActive'],
            ],
        );

        $this->notifySaved('Grup menu');
        $this->resetForm();
    }

    protected function saveItem(): void
    {
        $data = $this->validate([
            'label' => ['required', 'string', 'max:255'],
            'nodeType' => ['required', Rule::in(['link', 'header', 'divider'])],
            'icon' => ['nullable', 'string'],
            'route' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'target' => ['required', Rule::in(['_self', '_blank'])],
            'permission' => ['nullable', 'string'],
            'parentId' => ['nullable', 'integer'],
            'sort' => ['required', 'integer', 'min:0'],
            'isActive' => ['required', 'boolean'],
        ]);

        // Resolve group / parent from the selected parent option.
        $menuGroupId = null;
        $parentId = null;

        if (filled($data['parentId'])) {
            $found = collect($this->parentOptions())->firstWhere('id', $data['parentId']);

            if ($found) {
                if ($found['type'] === 'group') {
                    $menuGroupId = $found['id'];
                } else {
                    $parentItem = MenuItem::query()->find($found['id']);
                    $menuGroupId = $parentItem?->menu_group_id;
                    $parentId = $found['id'];
                }
            }
        }

        // When editing, preserve the existing group if no parent selected.
        if ($menuGroupId === null && $this->formMode === 'edit' && $this->editingType === 'item') {
            $menuGroupId = MenuItem::query()->whereKey($this->editingId)->value('menu_group_id');
        }

        MenuItem::query()->updateOrCreate(
            ['id' => $this->editingId],
            [
                'menu_group_id' => $menuGroupId,
                'parent_id' => $parentId,
                'label' => $data['label'],
                'type' => $data['nodeType'],
                'icon' => $data['icon'],
                'route' => $data['route'],
                'url' => $data['url'],
                'target' => $data['target'],
                'permission' => $data['permission'],
                'sort' => $data['sort'],
                'is_active' => $data['isActive'],
            ],
        );

        $this->notifySaved('Item menu');
        $this->resetForm();
    }

    /**
     * Delete a node (group or item).
     */
    public function deleteNode(int $id, string $type): void
    {
        if ($type === 'group') {
            $group = MenuGroup::query()->findOrFail($id);
            $group->allItems()->delete();
            $group->delete();
        } else {
            $item = MenuItem::query()->findOrFail($id);
            // Re-parent children to the item's parent (or root) before deleting.
            MenuItem::query()
                ->where('parent_id', $item->getKey())
                ->update(['parent_id' => $item->parent_id]);
            $item->delete();
        }

        Notification::make()
            ->title('Node menu dihapus')
            ->success()
            ->send();

        $this->resetForm();
    }

    protected function notifySaved(string $label): void
    {
        Notification::make()
            ->title($this->formMode === 'edit' ? "{$label} diperbarui" : "{$label} ditambahkan")
            ->success()
            ->send();
    }
}
