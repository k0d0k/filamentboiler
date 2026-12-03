@php
    use Modules\Menu\Support\MenuBuilder;

    $options = app(MenuBuilder::class)->groupOptions();
@endphp

@if (count($options))
    <div class="fi-sidebar-menu-switcher px-3 pb-3">
        <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">
            {{ __('menu::menu.group_selector') }}
        </label>

        <div class="relative">
            <select
                onchange="window.location.href = window.location.pathname + '?menu_group=' + encodeURIComponent(this.value)"
                class="block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
            >
                @foreach ($options as $option)
                    <option value="{{ $option['slug'] }}" @selected($option['active'])>
                        {{ $option['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
@endif
