<?php

namespace Modules\Menu\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Modules\Acl\Models\Permission;
use Modules\Menu\Filament\Forms\IconField;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;

/**
 * Unified menu builder: manages both the menu groups and their nested items
 * from a single screen. Groups are listed on the left, the selected group's
 * tree is rendered on the right and can be reordered or reparented by drag &
 * drop (native HTML5, no external library). Create / edit / delete run through
 * Filament action modals and the resulting structure is persisted back through
 * a single Livewire call.
 */
class MenuBuilder extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBarsArrowDown;

    protected static ?string $navigationLabel = 'Penyusun Menu';

    protected static ?string $title = 'Penyusun Menu';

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
            'groups' => MenuGroup::query()->withCount('allItems')->orderBy('sort')->get(),
            'tree' => $this->tree(),
        ];
    }

    public function selectGroup(int $groupId): void
    {
        $this->groupId = $groupId;
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            $this->createGroupAction(),
            $this->createItemAction(),
        ];
    }

    public function createGroupAction(): Action
    {
        return Action::make('createGroup')
            ->label('Tambah Grup')
            ->icon(Heroicon::OutlinedPlus)
            ->modalHeading('Tambah Grup Menu')
            ->modalSubmitActionLabel('Simpan')
            ->schema($this->groupSchema())
            ->action(function (array $data): void {
                $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
                $data['sort'] ??= (int) MenuGroup::query()->max('sort') + 1;

                $group = MenuGroup::query()->create($data);

                if (! $this->groupId) {
                    $this->groupId = $group->getKey();
                }

                Notification::make()->title('Grup menu ditambahkan')->success()->send();
            });
    }

    public function editGroupAction(): Action
    {
        return Action::make('editGroup')
            ->modalHeading('Ubah Grup Menu')
            ->modalSubmitActionLabel('Simpan')
            ->schema($this->groupSchema())
            ->fillForm(fn (array $arguments): array => MenuGroup::query()->find($arguments['id'])?->attributesToArray() ?? [])
            ->action(function (array $data, array $arguments): void {
                $data['slug'] = Str::slug($data['slug'] ?: $data['name']);

                MenuGroup::query()->whereKey($arguments['id'])->update($data);

                Notification::make()->title('Grup menu diperbarui')->success()->send();
            });
    }

    public function deleteGroupAction(): Action
    {
        return Action::make('deleteGroup')
            ->modalHeading('Hapus Grup Menu')
            ->modalDescription('Semua item di dalam grup ini juga akan dihapus.')
            ->modalSubmitActionLabel('Hapus')
            ->color('danger')
            ->requiresConfirmation()
            ->action(function (array $arguments): void {
                $group = MenuGroup::query()->find($arguments['id']);

                if (! $group) {
                    return;
                }

                foreach ($group->allItems as $item) {
                    $this->deleteItemCascade($item);
                }

                $group->delete();

                if ($this->groupId === (int) $arguments['id']) {
                    $this->groupId = MenuGroup::query()->orderBy('sort')->value('id');
                }

                Notification::make()->title('Grup menu dihapus')->success()->send();
            });
    }

    public function createItemAction(): Action
    {
        return Action::make('createItem')
            ->label('Tambah Item')
            ->icon(Heroicon::OutlinedPlus)
            ->modalHeading('Tambah Item Menu')
            ->modalSubmitActionLabel('Simpan')
            ->disabled(fn (): bool => ! $this->groupId)
            ->schema($this->itemSchema())
            ->fillForm(fn (array $arguments): array => [
                'menu_group_id' => $this->groupId,
                'parent_id' => $arguments['parent_id'] ?? null,
                'type' => 'link',
                'target' => '_self',
                'is_active' => true,
            ])
            ->action(function (array $data): void {
                $data['sort'] = filled($data['sort'] ?? null)
                    ? (int) $data['sort']
                    : (int) MenuItem::query()->where('menu_group_id', $data['menu_group_id'])->max('sort') + 1;

                MenuItem::query()->create($data);

                Notification::make()->title('Item menu ditambahkan')->success()->send();
            });
    }

    public function editItemAction(): Action
    {
        return Action::make('editItem')
            ->modalHeading('Ubah Item Menu')
            ->modalSubmitActionLabel('Simpan')
            ->schema($this->itemSchema())
            ->fillForm(fn (array $arguments): array => MenuItem::query()->find($arguments['id'])?->attributesToArray() ?? [])
            ->action(function (array $data, array $arguments): void {
                MenuItem::query()->whereKey($arguments['id'])->update($data);

                Notification::make()->title('Item menu diperbarui')->success()->send();
            });
    }

    public function deleteItemAction(): Action
    {
        return Action::make('deleteItem')
            ->modalHeading('Hapus Item Menu')
            ->modalDescription('Sub-item di bawahnya juga akan dihapus.')
            ->modalSubmitActionLabel('Hapus')
            ->color('danger')
            ->requiresConfirmation()
            ->action(function (array $arguments): void {
                $item = MenuItem::query()->find($arguments['id']);

                if ($item) {
                    $this->deleteItemCascade($item);
                }

                Notification::make()->title('Item menu dihapus')->success()->send();
            });
    }

    /**
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    protected function groupSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Nama Grup')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Slug')
                    ->maxLength(255)
                    ->helperText('Kosongkan untuk mengisi otomatis dari nama.'),
                ...IconField::make(),
                TextInput::make('sort')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]),
        ];
    }

    /**
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    protected function itemSchema(): array
    {
        return [
            Grid::make(2)->schema([
                Select::make('menu_group_id')
                    ->label('Grup Menu')
                    ->options(fn () => MenuGroup::query()->orderBy('sort')->pluck('name', 'id'))
                    ->required()
                    ->live()
                    ->native(false),

                Select::make('parent_id')
                    ->label('Induk (opsional)')
                    ->options(fn (Get $get) => MenuItem::query()
                        ->where('menu_group_id', $get('menu_group_id'))
                        ->whereNull('parent_id')
                        ->pluck('label', 'id'))
                    ->searchable()
                    ->native(false)
                    ->placeholder('— Tanpa induk (item utama) —'),

                TextInput::make('label')
                    ->label('Label')
                    ->required()
                    ->maxLength(255),

                Select::make('type')
                    ->label('Tipe')
                    ->options(['link' => 'Link', 'header' => 'Header', 'divider' => 'Divider'])
                    ->default('link')
                    ->required()
                    ->native(false),

                ...IconField::make(),

                TextInput::make('route')
                    ->label('Route name')
                    ->placeholder('contoh: filament.admin.pages.dashboard'),
                TextInput::make('url')
                    ->label('URL')
                    ->placeholder('https://...'),
                TextInput::make('target')
                    ->label('Target')
                    ->default('_self'),

                Select::make('permission')
                    ->label('Hak Akses (permission)')
                    ->options(fn () => Permission::query()->orderBy('slug')->pluck('name', 'slug'))
                    ->searchable()
                    ->native(false)
                    ->placeholder('— Semua pengguna —'),

                TextInput::make('sort')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]),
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
                'type' => $item->type,
                'is_active' => (bool) $item->is_active,
                'children' => $this->branch($items, $item->getKey()),
            ])
            ->values()
            ->all();
    }

    protected function deleteItemCascade(MenuItem $item): void
    {
        foreach ($item->children as $child) {
            $this->deleteItemCascade($child);
        }

        $item->delete();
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
