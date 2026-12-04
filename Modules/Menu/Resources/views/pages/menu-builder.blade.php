<x-filament-panels::page>
    <div
        x-data="menuTreeBuilder()"
        class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_380px]"
    >
        {{-- Left: Tree --}}
        <div>
            <div class="mb-3 flex items-start justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Struktur Menu <span class="font-normal text-gray-500">(drag &amp; drop)</span>
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Ubah posisi/anak dengan menggeser ikon
                    <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedBars3" class="inline h-3.5 w-3.5" />
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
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
                        Belum ada menu. Tambahkan grup menu pertama di panel kanan.
                    </p>
                @endif
            </div>
        </div>

        {{-- Right: Form --}}
        <div>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ $formMode === 'edit' ? 'Ubah Menu' : 'Tambah Menu' }}
                </h2>
                @if ($formMode === 'edit')
                    <button
                        type="button"
                        wire:click="resetForm"
                        class="text-xs font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
                    >
                        + Tambah baru
                    </button>
                @endif
            </div>

            <form wire:submit="saveNode" class="space-y-4 rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
                {{-- Tipe --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tipe</label>
                    <select
                        wire:model.live="nodeType"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                    >
                        <option value="link">Link</option>
                        <option value="group">Group</option>
                        <option value="header">Header</option>
                        <option value="divider">Divider</option>
                    </select>
                    @error('nodeType') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                </div>

                @if ($nodeType === 'group')
                    {{-- Group fields --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Grup</label>
                        <input type="text" wire:model="name" placeholder="contoh: Data Master"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white" />
                        @error('name') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                        <input type="text" wire:model="groupSlug" placeholder="contoh: data-master"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white" />
                        @error('groupSlug') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>
                @else
                    {{-- Item fields --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Label</label>
                        <input type="text" wire:model="label" placeholder="contoh: Dashboard"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white" />
                        @error('label') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Parent</label>
                        <select
                            wire:model="parentId"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                            <option value="">- (root)</option>
                            @foreach ($parentOptions as $option)
                                <option value="{{ $option['id'] }}">
                                    [{{ $option['type'] }}] {{ $option['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('parentId') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>
                @endif

                {{-- Icon --}}
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Ikon</label>
                    <select
                        wire:model.live="icon"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                    >
                        <option value="">- Pilih ikon -</option>
                        @foreach ($icons as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($icon)
                        <div class="mt-1 flex items-center gap-2 text-xs text-gray-500">
                            <x-filament::icon :icon="\Modules\Menu\Support\IconLibrary::resolve($icon)" class="h-4 w-4" />
                            <span class="font-mono">{{ $icon }}</span>
                        </div>
                    @endif
                    @error('icon') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                </div>

                @if ($nodeType !== 'group')
                    {{-- Route --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Route name</label>
                        <input type="text" wire:model="route" placeholder="contoh: filament.admin.pages.dashboard"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white" />
                        @error('route') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- URL --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">URL</label>
                        <input type="text" wire:model="url" placeholder="https://..."
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white" />
                        @error('url') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Target --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Target</label>
                        <select
                            wire:model="target"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                            <option value="_self">Tab yang sama (_self)</option>
                            <option value="_blank">Tab baru (_blank)</option>
                        </select>
                        @error('target') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>

                    {{-- Permission --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Hak Akses (permission)</label>
                        <select
                            wire:model="permission"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                        >
                            <option value="">- Semua pengguna -</option>
                            @foreach ($permissions as $slug => $name)
                                <option value="{{ $slug }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('permission') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>
                @endif

                {{-- Sort & Active --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Urutan</label>
                        <input type="number" wire:model="sort" min="0"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white" />
                        @error('sort') <span class="mt-1 block text-xs text-danger-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" wire:model="isActive" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                            Aktif
                        </label>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex gap-2 pt-2">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                        {{ $formMode === 'edit' ? 'Simpan Perubahan' : 'Tambah Menu' }}
                    </button>
                    @if ($formMode === 'edit')
                        <button type="button" wire:click="resetForm"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:text-gray-300 dark:hover:bg-white/5">
                            Batal
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @once
        <script>
            function menuTreeBuilder() {
                return {
                    dragging: null,

                    onDragStart(event) {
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
                                    node_type: li.dataset.type,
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
            .menu-tree { margin-inline-start: 1.25rem; min-height: 0.5rem; }
            .menu-tree-root > .menu-tree { margin-inline-start: 0; }
            .menu-node {
                display: flex; align-items: center; gap: 0.5rem;
                padding: 0.5rem 0.75rem; margin-block: 0.25rem;
                border: 1px solid rgb(229 231 235); border-radius: 0.5rem;
                background: #fff; cursor: grab;
            }
            .dark .menu-node { border-color: rgba(255,255,255,.1); background: rgb(17 24 39); }
            .drag-handle { color: rgb(156 163 175); cursor: grab; flex-shrink: 0; }
            .menu-node-badge {
                display: inline-flex; align-items: center;
                padding: 0.125rem 0.5rem; border-radius: 9999px;
                font-size: 0.7rem; font-weight: 500; text-transform: lowercase;
                background: rgb(229 231 235); color: rgb(55 65 81);
            }
            .dark .menu-node-badge { background: rgba(255,255,255,.1); color: rgb(209 213 219); }
            .menu-node-meta {
                font-size: 0.75rem; color: rgb(107 114 128);
                font-family: ui-monospace, monospace;
            }
            .dark .menu-node-meta { color: rgb(156 163 175); }
            .menu-action-btn {
                display: inline-flex; align-items: center; gap: 0.25rem;
                padding: 0.25rem 0.5rem; border-radius: 0.375rem;
                font-size: 0.75rem; font-weight: 500;
                border: 1px solid rgb(229 231 235); background: #fff;
                color: rgb(55 65 81); cursor: pointer; transition: all .15s;
            }
            .dark .menu-action-btn {
                border-color: rgba(255,255,255,.1); background: rgb(17 24 39);
                color: rgb(209 213 219);
            }
            .menu-action-edit:hover { border-color: rgb(59 130 246); color: rgb(59 130 246); }
            .menu-action-delete { color: rgb(220 38 38); border-color: rgb(254 202 202); }
            .dark .menu-action-delete { color: rgb(248 113 113); border-color: rgba(248,113,113,.3); }
            .menu-action-delete:hover { background: rgb(254 226 226); }
            .drop-before > .menu-node { border-top: 2px solid rgb(59 130 246); }
            .drop-after > .menu-node { border-bottom: 2px solid rgb(59 130 246); }
            .drop-inside > .menu-node { outline: 2px dashed rgb(59 130 246); }
        </style>
    @endonce
</x-filament-panels::page>
