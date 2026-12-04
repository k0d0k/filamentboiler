@php
    use Modules\Menu\Support\IconLibrary;

    $typeLabels = ['link' => 'Link', 'header' => 'Header', 'divider' => 'Divider'];
@endphp

<ul class="menu-tree">
    @foreach ($nodes as $node)
        <li
            class="menu-node-item"
            draggable="true"
            data-id="{{ $node['id'] }}"
            wire:key="item-{{ $node['id'] }}"
        >
            <div class="menu-node">
                <span class="drag-handle" title="Tarik untuk memindahkan">
                    <x-filament::icon icon="heroicon-m-bars-3" class="h-4 w-4" />
                </span>

                @php($icon = IconLibrary::resolve($node['icon']))
                <x-filament::icon
                    :icon="$icon ?? 'heroicon-o-question-mark-circle'"
                    @class(['h-4 w-4', 'text-primary-600 dark:text-primary-400' => $icon, 'text-gray-300 dark:text-gray-600' => ! $icon])
                />

                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                    {{ $node['label'] }}
                </span>

                <x-filament::badge color="gray" size="sm">
                    {{ $typeLabels[$node['type']] ?? $node['type'] }}
                </x-filament::badge>

                @unless ($node['is_active'])
                    <x-filament::badge color="warning" size="sm">nonaktif</x-filament::badge>
                @endunless

                <div class="menu-node-actions">
                    <x-filament::icon-button
                        icon="heroicon-m-plus"
                        size="sm"
                        color="gray"
                        label="Tambah sub-item"
                        wire:click.stop="mountAction('createItem', { parent_id: {{ $node['id'] }} })"
                    />
                    <x-filament::icon-button
                        icon="heroicon-m-pencil-square"
                        size="sm"
                        color="gray"
                        label="Ubah item"
                        wire:click.stop="mountAction('editItem', { id: {{ $node['id'] }} })"
                    />
                    <x-filament::icon-button
                        icon="heroicon-m-trash"
                        size="sm"
                        color="danger"
                        label="Hapus item"
                        wire:click.stop="mountAction('deleteItem', { id: {{ $node['id'] }} })"
                    />
                </div>
            </div>

            @include('menu::pages.partials.tree', ['nodes' => $node['children']])
        </li>
    @endforeach
</ul>
