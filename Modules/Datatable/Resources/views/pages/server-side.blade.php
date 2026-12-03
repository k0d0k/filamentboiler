<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600 dark:text-gray-300">Dataset</label>
            <select
                onchange="window.location.search = '?dataset=' + encodeURIComponent(this.value)"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
            >
                @foreach ($options as $key => $label)
                    <option value="{{ $key }}" @selected($key === $dataset)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
            <table id="server-side-table" class="display w-full" style="width:100%"></table>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const columns = @json($columns);

                new DataTable('#server-side-table', {
                    processing: true,
                    serverSide: true,
                    ajax: @json($endpoint),
                    columns: columns,
                    pageLength: 10,
                    order: [],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
                    },
                });
            });
        </script>
    @endpush
</x-filament-panels::page>
