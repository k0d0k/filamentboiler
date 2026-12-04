@php
    use Modules\Menu\Support\IconLibrary;

    $selectedGroup = $groups->firstWhere('id', $groupId);
@endphp

<x-filament-panels::page>
    <div
        x-data="menuTreeBuilder()"
        class="grid grid-cols-1 gap-4 lg:grid-cols-3"
    >
        {{-- Menu groups --}}
        <x-filament::section class="lg:col-span-1">
            <x-slot name="heading">Grup Menu</x-slot>
            <x-slot name="description">Pilih grup untuk menyusun itemnya.</x-slot>
            <x-slot name="afterHeader">
                <x-filament::button
                    size="sm"
                    icon="heroicon-m-plus"
                    wire:click="mountAction('createGroup')"
                >
                    Tambah
                </x-filament::button>
            </x-slot>

            @if ($groups->isEmpty())
                <p class="py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada grup menu. Tambahkan grup terlebih dahulu.
                </p>
            @else
                <ul class="space-y-2">
                    @foreach ($groups as $group)
                        @php($isSelected = $group->id === $groupId)
                        @php($groupIcon = IconLibrary::resolve($group->icon))
                        <li
                            wire:key="group-{{ $group->id }}"
                            wire:click="selectGroup({{ $group->id }})"
                            @class([
                                'group flex cursor-pointer items-center gap-3 rounded-lg border px-3 py-2 transition',
                                'border-primary-500 bg-primary-50 dark:bg-primary-500/10' => $isSelected,
                                'border-gray-200 hover:border-gray-300 dark:border-white/10 dark:hover:border-white/20' => ! $isSelected,
                            ])
                        >
                            @if ($groupIcon)
                                <x-filament::icon :icon="$groupIcon" class="h-5 w-5 text-primary-600 dark:text-primary-400" />
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-800 dark:text-gray-100">
                                    {{ $group->name }}
                                </p>
                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $group->all_items_count }} item &middot; {{ $group->slug }}
                                </p>
                            </div>

                            @unless ($group->is_active)
                                <x-filament::badge color="gray" size="sm">nonaktif</x-filament::badge>
                            @endunless

                            <div class="flex items-center gap-1">
                                <x-filament::icon-button
                                    icon="heroicon-m-pencil-square"
                                    size="sm"
                                    color="gray"
                                    label="Ubah grup"
                                    wire:click.stop="mountAction('editGroup', { id: {{ $group->id }} })"
                                />
                                <x-filament::icon-button
                                    icon="heroicon-m-trash"
                                    size="sm"
                                    color="danger"
                                    label="Hapus grup"
                                    wire:click.stop="mountAction('deleteGroup', { id: {{ $group->id }} })"
                                />
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-filament::section>

        {{-- Items of the selected group --}}
        <x-filament::section class="lg:col-span-2">
            <x-slot name="heading">{{ $selectedGroup?->name ?? 'Item Menu' }}</x-slot>
            <x-slot name="description">
                Tarik &amp; lepas untuk mengubah urutan atau menyarangkan item. Perubahan urutan tersimpan otomatis.
            </x-slot>
            <x-slot name="afterHeader">
                <x-filament::button
                    size="sm"
                    icon="heroicon-m-plus"
                    :disabled="! $groupId"
                    wire:click="mountAction('createItem')"
                >
                    Tambah Item
                </x-filament::button>
            </x-slot>

            @if (count($tree))
                <div
                    class="menu-tree-root"
                    x-on:dragstart="onDragStart($event)"
                    x-on:dragover.prevent="onDragOver($event)"
                    x-on:dragleave="onDragLeave($event)"
                    x-on:drop.prevent="onDrop($event)"
                    x-on:dragend="clear()"
                >
                    @include('menu::pages.partials.tree', ['nodes' => $tree])
                </div>
            @else
                <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    @if ($groupId)
                        Belum ada item pada grup ini.
                    @else
                        Belum ada grup menu. Tambahkan grup terlebih dahulu.
                    @endif
                </p>
            @endif
        </x-filament::section>
    </div>

    @once
        <script>
            function menuTreeBuilder() {
                return {
                    dragging: null,

                    onDragStart(event) {
                        if (event.target.closest('button, a, [wire\\:click]')) {
                            event.preventDefault();

                            return;
                        }

                        const li = event.target.closest('.menu-node-item');

                        if (! li) {
                            return;
                        }

                        this.dragging = li;
                        event.dataTransfer.effectAllowed = 'move';
                        event.dataTransfer.setData('text/plain', li.dataset.id);
                    },

                    onDragOver(event) {
                        if (! this.dragging) {
                            return;
                        }

                        this.clearMarks();

                        const li = event.target.closest('.menu-node-item');

                        if (! li || li === this.dragging || li.contains(this.dragging)) {
                            return;
                        }

                        const zone = this.zone(event, li);
                        li.classList.add('drop-' + zone);
                    },

                    onDragLeave() {
                        this.clearMarks();
                    },

                    onDrop(event) {
                        if (! this.dragging) {
                            return;
                        }

                        const li = event.target.closest('.menu-node-item');

                        if (li && li !== this.dragging && ! li.contains(this.dragging)) {
                            const zone = this.zone(event, li);

                            if (zone === 'inside') {
                                const target = li.querySelector(':scope > .menu-tree');

                                if (target) {
                                    target.appendChild(this.dragging);
                                }
                            } else if (zone === 'before') {
                                li.parentNode.insertBefore(this.dragging, li);
                            } else {
                                li.parentNode.insertBefore(this.dragging, li.nextSibling);
                            }
                        } else if (! li) {
                            const ul = event.target.closest('.menu-tree');

                            if (ul && ! ul.contains(this.dragging)) {
                                ul.appendChild(this.dragging);
                            }
                        }

                        this.clear();
                        this.save();
                    },

                    zone(event, li) {
                        const rect = li.getBoundingClientRect();
                        const y = event.clientY - rect.top;

                        if (y < rect.height * 0.3) {
                            return 'before';
                        }

                        if (y > rect.height * 0.7) {
                            return 'after';
                        }

                        return 'inside';
                    },

                    serialize(ul) {
                        return Array.from(ul.children)
                            .filter((el) => el.classList.contains('menu-node-item'))
                            .map((li) => {
                                const childUl = li.querySelector(':scope > .menu-tree');

                                return {
                                    id: parseInt(li.dataset.id, 10),
                                    children: childUl ? this.serialize(childUl) : [],
                                };
                            });
                    },

                    save() {
                        const root = document.querySelector('.menu-tree-root');

                        if (root) {
                            this.$wire.saveTree(this.serialize(root));
                        }
                    },

                    clearMarks() {
                        document
                            .querySelectorAll('.drop-before, .drop-after, .drop-inside')
                            .forEach((el) => el.classList.remove('drop-before', 'drop-after', 'drop-inside'));
                    },

                    clear() {
                        this.dragging = null;
                        this.clearMarks();
                    },
                };
            }
        </script>

        <style>
            .menu-node-item { list-style: none; }
            .menu-tree { margin-inline-start: 1.5rem; min-height: 0.5rem; }
            .menu-tree-root > .menu-tree { margin-inline-start: 0; }
            .menu-node {
                display: flex; align-items: center; gap: 0.5rem;
                padding: 0.5rem 0.75rem; margin-block: 0.25rem;
                border: 1px solid rgb(229 231 235); border-radius: 0.5rem;
                background: #fff; cursor: grab;
            }
            .dark .menu-node { border-color: rgba(255,255,255,.1); background: rgb(17 24 39); }
            .drag-handle { color: rgb(156 163 175); cursor: grab; }
            .menu-node-actions { margin-inline-start: auto; display: flex; align-items: center; gap: 0.25rem; }
            .drop-before > .menu-node { border-top: 2px solid rgb(59 130 246); }
            .drop-after > .menu-node { border-bottom: 2px solid rgb(59 130 246); }
            .drop-inside > .menu-node { outline: 2px dashed rgb(59 130 246); }
        </style>
    @endonce
</x-filament-panels::page>
