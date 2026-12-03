@php
    use Modules\Menu\Support\IconLibrary;
@endphp

<ul class="menu-tree">
    @foreach ($nodes as $node)
        <li class="menu-node-item" draggable="true" data-id="{{ $node['id'] }}">
            <div class="menu-node">
                <span class="drag-handle" title="Tarik untuk memindahkan">
                    <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedBars3" class="h-4 w-4" />
                </span>

                @php($icon = IconLibrary::resolve($node['icon']))
                @if ($icon)
                    <x-filament::icon :icon="$icon" class="h-4 w-4 text-primary-600" />
                @endif

                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                    {{ $node['label'] }}
                </span>

                @unless ($node['is_active'])
                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] text-gray-500 dark:bg-white/10">
                        nonaktif
                    </span>
                @endunless
            </div>

            @include('menu::pages.partials.tree', ['nodes' => $node['children']])
        </li>
    @endforeach
</ul>
