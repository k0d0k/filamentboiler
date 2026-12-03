<?php

namespace Modules\Datatable\Support;

use Closure;

/**
 * Registry of server-side (Yajra) datasets. Any module can publish a dataset
 * that the generic JSON endpoint and the demo page can render.
 */
class DatatableRegistry
{
    /**
     * @var array<string, array{
     *     label: string,
     *     query: Closure,
     *     columns: array<int, array{data: string, title: string, searchable?: bool, orderable?: bool, render?: Closure}>,
     *     permission: ?string
     * }>
     */
    protected array $datasets = [];

    /**
     * @param  Closure(): \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder  $query
     * @param  array<int, array{data: string, title: string, searchable?: bool, orderable?: bool, render?: Closure}>  $columns
     */
    public function register(string $key, string $label, Closure $query, array $columns, ?string $permission = null): void
    {
        $this->datasets[$key] = compact('label', 'query', 'columns', 'permission');
    }

    /**
     * @return array{label: string, query: Closure, columns: array, permission: ?string}|null
     */
    public function get(string $key): ?array
    {
        return $this->datasets[$key] ?? null;
    }

    /**
     * @return array<string, string>  key => label
     */
    public function options(): array
    {
        return collect($this->datasets)->mapWithKeys(
            fn (array $dataset, string $key) => [$key => $dataset['label']],
        )->all();
    }

    /**
     * Column meta without the (non-serialisable) render closures.
     *
     * @return array<int, array{data: string, title: string}>
     */
    public function columnMeta(string $key): array
    {
        return collect($this->get($key)['columns'] ?? [])
            ->map(fn (array $column) => [
                'data' => $column['data'],
                'title' => $column['title'],
            ])
            ->all();
    }
}
