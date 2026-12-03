<x-filament-panels::page>
    <div
        x-data="reportBuilder({
            selected: @js($selected),
            fields: @js($fields),
        })"
        @report-source-updated.window="selected = []"
        class="space-y-6"
    >
        {{-- Source picker --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-white/10 dark:bg-gray-900">
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Sumber Data</label>
            <select wire:model.live="source"
                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
                @foreach ($options as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Available fields --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-white/10 dark:bg-gray-900">
                <h3 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Pilih Kolom</h3>
                <div class="space-y-4">
                    @foreach (collect($fields)->groupBy('group') as $group => $items)
                        <div>
                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $group }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($items as $field)
                                    <button type="button"
                                        x-show="! selected.includes(@js($field['key']))"
                                        @click="add(@js($field['key']))"
                                        class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 hover:border-primary-400 hover:bg-primary-50 dark:border-white/10 dark:bg-white/5 dark:text-gray-200 dark:hover:bg-primary-500/10">
                                        {{ $field['label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Report layout (drop zone) --}}
            <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 dark:border-white/15 dark:bg-white/5"
                x-ref="dropzone"
                @dragover.prevent
                @drop.prevent="onDrop($event)">
                <h3 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Susunan Laporan</h3>

                <template x-if="selected.length === 0">
                    <p class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-xs text-gray-400 dark:border-white/10">
                        Seret kolom ke sini atau klik kolom di sebelah kiri.
                    </p>
                </template>

                <ul class="space-y-2" x-ref="list">
                    <template x-for="(key, index) in selected" :key="key">
                        <li draggable="true"
                            @dragstart="onDragStart(index, $event)"
                            @dragover.prevent="onDragOver(index, $event)"
                            @dragend="onDragEnd()"
                            :class="{ 'opacity-40': draggingIndex === index }"
                            class="flex cursor-move items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm shadow-sm dark:border-white/10 dark:bg-gray-900">
                            <span class="text-gray-700 dark:text-gray-200" x-text="labelFor(key)"></span>
                            <button type="button" @click="remove(key)"
                                class="rounded px-2 text-xs text-danger-600 hover:bg-danger-50 dark:hover:bg-danger-500/10">
                                Hapus
                            </button>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button type="button" wire:click="generate"
                class="rounded-lg bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-500"
                wire:loading.attr="disabled">
                Generate Laporan
            </button>
        </div>

        {{-- Preview --}}
        @if (count($preview['rows']))
            <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-white/10">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                        <thead class="bg-gray-50 dark:bg-white/5">
                            <tr>
                                @foreach ($preview['headers'] as $header)
                                    <th class="whitespace-nowrap px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                        {{ $header }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @foreach ($preview['rows'] as $row)
                                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                    @foreach ($row as $cell)
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700 dark:text-gray-200">
                                            {{ is_scalar($cell) || is_null($cell) ? $cell : json_encode($cell) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function reportBuilder(config) {
                return {
                    selected: config.selected ?? [],
                    fields: config.fields ?? [],
                    draggingIndex: null,

                    labelFor(key) {
                        const field = this.fields.find((item) => item.key === key);
                        return field ? field.label : key;
                    },

                    add(key) {
                        if (! this.selected.includes(key)) {
                            this.selected.push(key);
                            this.$wire.addField(key);
                        }
                    },

                    remove(key) {
                        this.selected = this.selected.filter((item) => item !== key);
                        this.$wire.removeField(key);
                    },

                    onDragStart(index) {
                        this.draggingIndex = index;
                    },

                    onDragOver(index, event) {
                        if (this.draggingIndex === null || this.draggingIndex === index) {
                            return;
                        }

                        const moved = this.selected.splice(this.draggingIndex, 1)[0];
                        this.selected.splice(index, 0, moved);
                        this.draggingIndex = index;
                    },

                    onDragEnd() {
                        this.draggingIndex = null;
                        this.$wire.reorder(this.selected);
                    },

                    onDrop() {
                        this.draggingIndex = null;
                        this.$wire.reorder(this.selected);
                    },
                };
            }
        </script>
    @endpush
</x-filament-panels::page>
