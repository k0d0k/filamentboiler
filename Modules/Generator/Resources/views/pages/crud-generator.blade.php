<x-filament-panels::page>
    <form wire:submit="generate" class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-white/10 dark:bg-gray-900">
            <h3 class="mb-4 text-sm font-semibold text-gray-900 dark:text-white">Definisi Modul</h3>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Nama Modul</label>
                    <input type="text" wire:model="module" placeholder="Inventory"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
                    @error('module') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Nama Model</label>
                    <input type="text" wire:model="model" placeholder="Product"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
                    @error('model') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Database</label>
                    <select wire:model="connection"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
                        <option value="tenant">Database Tenant (per sekolah)</option>
                        <option value="central">Database Pusat</option>
                    </select>
                </div>

                <label class="flex items-center gap-2 self-end pb-2">
                    <input type="checkbox" wire:model="migrate"
                        class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5">
                    <span class="text-sm text-gray-600 dark:text-gray-300">Jalankan migrasi setelah dibuat</span>
                </label>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-white/10 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Kolom Tabel</h3>
                <button type="button" wire:click="addField"
                    class="rounded-lg bg-primary-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-primary-500">
                    + Tambah Kolom
                </button>
            </div>

            <div class="space-y-3">
                @foreach ($fields as $index => $field)
                    <div class="grid items-end gap-3 rounded-lg border border-gray-100 p-3 sm:grid-cols-[2fr_1.5fr_auto_auto_auto] dark:border-white/10"
                        wire:key="field-{{ $index }}">
                        <div>
                            <label class="mb-1 block text-xs text-gray-500">Nama kolom</label>
                            <input type="text" wire:model="fields.{{ $index }}.name"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
                            @error("fields.$index.name") <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs text-gray-500">Tipe</label>
                            <select wire:model="fields.{{ $index }}.type"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
                                @foreach (\Modules\Generator\Filament\Pages\CrudGenerator::fieldTypes() as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <label class="flex items-center gap-1.5 pb-2 text-xs text-gray-600 dark:text-gray-300">
                            <input type="checkbox" wire:model="fields.{{ $index }}.nullable"
                                class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5">
                            nullable
                        </label>
                        <label class="flex items-center gap-1.5 pb-2 text-xs text-gray-600 dark:text-gray-300">
                            <input type="checkbox" wire:model="fields.{{ $index }}.unique"
                                class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5">
                            unique
                        </label>
                        <button type="button" wire:click="removeField({{ $index }})"
                            class="mb-1 rounded-lg px-2 py-1.5 text-xs text-danger-600 hover:bg-danger-50 dark:hover:bg-danger-500/10">
                            Hapus
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="rounded-lg bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-500"
                wire:loading.attr="disabled">
                Generate Modul
            </button>
        </div>
    </form>

    @if (count($createdFiles))
        <div class="rounded-xl border border-success-200 bg-success-50 p-5 dark:border-success-500/20 dark:bg-success-500/10">
            <h3 class="mb-3 text-sm font-semibold text-success-800 dark:text-success-300">File dibuat</h3>
            <ul class="space-y-1 text-xs text-success-700 dark:text-success-400">
                @foreach ($createdFiles as $file)
                    <li class="font-mono">{{ str_replace(base_path().'/', '', $file) }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</x-filament-panels::page>
