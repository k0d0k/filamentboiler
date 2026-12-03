<x-filament-panels::page>
    <div
        x-data="menuTreeBuilder()"
        class="space-y-4"
    >
        {{-- Group selector --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-600 dark:text-gray-300">
                    {{ __('menu::menu.group_selector') }}
                </label>
                <select
                    wire:model.live="groupId"
                    class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                >
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Tarik &amp; lepas untuk memindahkan atau menyarangkan item. Perubahan tersimpan otomatis.
            </p>
        </div>

        {{-- Tree --}}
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
                <p class="py-8 text-center text-sm text-gray-500">
                    Belum ada item pada grup ini.
                </p>
            @endif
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
            .menu-node {
                display: flex; align-items: center; gap: 0.5rem;
                padding: 0.5rem 0.75rem; margin-block: 0.25rem;
                border: 1px solid rgb(229 231 235); border-radius: 0.5rem;
                background: #fff; cursor: grab;
            }
            .dark .menu-node { border-color: rgba(255,255,255,.1); background: rgb(17 24 39); }
            .drag-handle { color: rgb(156 163 175); cursor: grab; }
            .drop-before > .menu-node { border-top: 2px solid rgb(59 130 246); }
            .drop-after > .menu-node { border-bottom: 2px solid rgb(59 130 246); }
            .drop-inside > .menu-node { outline: 2px dashed rgb(59 130 246); }
        </style>
    @endonce
</x-filament-panels::page>
