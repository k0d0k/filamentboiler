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
 * Every active menu group becomes its own collapsible sidebar group, so all
 * items from the menu_groups / menu_items tables are always reachable without
 * switching groups.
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

        $user = Filament::auth()->user();

        foreach ($groups as $group) {
            $items = $this->mapAllowed($group, $user);

            if ($items === []) {
                continue;
            }

            $builder->group(
                NavigationGroup::make($group->name)
                    ->icon(IconLibrary::resolve($group->icon))
                    ->collapsible()
                    ->items($items),
            );
        }

        return $builder;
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
