<?php

namespace Modules\Menu\Support;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;

/**
 * Turns the DB-driven menu records into Filament navigation.
 *
 * The sidebar shows ONE menu group at a time - chosen from the group dropdown
 * at the top of the sidebar - so items are never collapsed into accordions.
 */
class MenuBuilder
{
    public function build(NavigationBuilder $builder): NavigationBuilder
    {
        $groups = MenuGroup::query()
            ->where('is_active', true)
            ->orderBy('sort')
            ->with(['allItems'])
            ->get();

        if ($groups->isEmpty()) {
            return $builder;
        }

        $activeSlug = $this->activeGroupSlug($groups->pluck('slug')->all());

        foreach ($groups as $group) {
            if ($group->slug !== $activeSlug) {
                continue;
            }

            $items = $this->items($group);

            if ($items === []) {
                continue;
            }

            $builder->group(
                NavigationGroup::make($group->name)
                    ->icon(IconLibrary::resolve($group->icon))
                    ->collapsible(false),
                $items,
            );
        }

        return $builder;
    }

    /**
     * All group choices for the sidebar dropdown (respecting permissions).
     *
     * @return array<int, array{slug: string, name: string, icon: ?string, active: bool}>
     */
    public function groupOptions(): array
    {
        $groups = MenuGroup::query()->where('is_active', true)->orderBy('sort')->with('allItems')->get();
        $active = $this->activeGroupSlug($groups->pluck('slug')->all());
        $user = Filament::auth()->user();

        return $groups
            ->filter(fn (MenuGroup $group) => $this->mapAllowed($group, $user) !== [])
            ->map(fn (MenuGroup $group) => [
                'slug' => $group->slug,
                'name' => $group->name,
                'icon' => $group->icon,
                'active' => $group->slug === $active,
            ])
            ->values()
            ->all();
    }

    protected function activeGroupSlug(array $slugs): ?string
    {
        $requested = request()->query('menu_group') ?? session('menu_group');

        if ($requested && in_array($requested, $slugs, true)) {
            session(['menu_group' => $requested]);

            return $requested;
        }

        return $slugs[0] ?? null;
    }

    /**
     * @return array<int, NavigationItem>
     */
    protected function items(MenuGroup $group): array
    {
        $user = Filament::auth()->user();

        return $this->mapAllowed($group, $user);
    }

    /**
     * @return array<int, NavigationItem>
     */
    protected function mapAllowed(MenuGroup $group, $user): array
    {
        return collect($group->allItems)
            ->whereNull('parent_id')
            ->sortBy('sort')
            ->filter(fn (MenuItem $item) => $this->visible($item, $user))
            ->map(fn (MenuItem $item) => $this->toNavigationItem($item, $group, $user))
            ->values()
            ->all();
    }

    protected function toNavigationItem(MenuItem $item, MenuGroup $group, $user): NavigationItem
    {
        $nav = NavigationItem::make($item->label)
            ->group($group->name)
            ->icon(IconLibrary::resolve($item->icon))
            ->sort($item->sort);

        if ($item->url) {
            $nav->url($item->url, shouldOpenInNewTab: $item->target === '_blank');
        } elseif ($item->route) {
            $nav->url(fn () => route($item->route));
        }

        $children = collect($item->children)
            ->filter(fn (MenuItem $child) => $this->visible($child, $user))
            ->map(fn (MenuItem $child) => $this->toNavigationItem($child, $group, $user))
            ->values()
            ->all();

        if ($children !== []) {
            $nav->childItems($children);
        }

        return $nav;
    }

    protected function visible(MenuItem $item, $user): bool
    {
        if (! $item->is_active) {
            return false;
        }

        if (filled($item->permission) && $user) {
            return $user->hasPermissionTo($item->permission);
        }

        return true;
    }
}
