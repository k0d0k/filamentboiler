@php
    use Modules\Menu\Support\IconLibrary;
@endphp

<ul class="menu-tree">
    @foreach ($nodes as $node)
        <li
            class="menu-node-item"
            draggable="true"
            data-id="{{ $node['id'] }}"
            data-type="{{ $node['node_type'] }}"
        >
            <div class="menu-node">
                <span class="drag-handle" title="Tarik untuk memindahkan">
                    <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedBars3" class="h-4 w-4" />
                </span>

                @php($icon = IconLibrary::resolve($node['icon']))
                @if ($icon)
                    <x-filament::icon :icon="$icon" class="h-4 w-4 text-primary-600 dark:text-primary-400" />
                @endif

                <span class="menu-node-badge">{{ $node['node_type'] }}</span>

                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                    {{ $node['label'] }}
                </span>

                @if (! empty($node['slug']))
                    <span class="menu-node-meta">{{ $node['slug'] }}</span>
                @endif

                @if (! empty($node['route']))
                    <span class="menu-node-meta">{{ $node['route'] }}</span>
                @endif

                @unless ($node['is_active'])
                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[10px] text-gray-500 dark:bg-white/10 dark:text-gray-400">
                        nonaktif
                    </span>
                @endunless

                <div class="ml-auto flex items-center gap-1">
                    <button
                        type="button"
                        class="menu-action-btn menu-action-edit"
                        wire:click="editNode({{ $node['id'] }}, '{{ $node['node_type'] === 'group' ? 'group' : 'item' }}')"
                        title="Ubah"
                    >
                        <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedPencilSquare" class="h-4 w-4" />
                        <span>Ubah</span>
                    </button>
                    <button
                        type="button"
                        class="menu-action-btn menu-action-delete"
                        wire:click="deleteNode({{ $node['id'] }}, '{{ $node['node_type'] === 'group' ? 'group' : 'item' }}')"
                        wire:confirm="Yakin ingin menghapus node ini dan semua turunannya?"
                        title="Hapus"
                    >
                        <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedTrash" class="h-4 w-4" />
                        <span>Hapus</span>
                    </button>
                </div>
            </div>

            @include('menu::pages.partials.tree', ['nodes' => $node['children']])
        </li>
    @endforeach
</ul>
