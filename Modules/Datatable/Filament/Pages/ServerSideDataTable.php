<?php

namespace Modules\Datatable\Filament\Pages;

use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\Request;
use Modules\Datatable\Support\DatatableRegistry;

/**
 * Demonstrates a Yajra server-side DataTable inside a Filament page. The table
 * markup is plain HTML enhanced by DataTables, fed by the JSON endpoint.
 */
class ServerSideDataTable extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

    protected static string|\UnitEnum|null $navigationGroup = 'Data';

    protected static ?string $navigationLabel = 'Server-Side DataTable';

    protected static ?int $navigationSort = 10;

    protected string $view = 'datatable::pages.server-side';

    public string $dataset = 'users';

    public function mount(Request $request): void
    {
        $registry = app(DatatableRegistry::class);
        $requested = (string) $request->query('dataset', 'users');

        $this->dataset = array_key_exists($requested, $registry->options()) ? $requested : 'users';
    }

    /**
     * @return array<string, mixed>
     */
    public function getViewData(): array
    {
        $registry = app(DatatableRegistry::class);

        return [
            'options' => $registry->options(),
            'dataset' => $this->dataset,
            'columns' => $registry->columnMeta($this->dataset),
            'endpoint' => route('datatables.server-side', $this->dataset),
        ];
    }
}
