<?php

namespace Modules\Generator\Support;

use Illuminate\Support\Str;
use RuntimeException;

/**
 * Executes a report definition: a base source plus the ordered list of fields
 * (optionally from related models) the user dragged into the report.
 */
class ReportBuilder
{
    public function __construct(protected ReportRegistry $registry) {}

    /**
     * @param  array<int, string>  $columns  field keys, e.g. "name" or "roles.name"
     * @return array{headers: array<int, string>, rows: array<int, array<int, mixed>>}
     */
    public function build(string $source, array $columns): array
    {
        $definition = $this->registry->get($source);

        if (! $definition) {
            throw new RuntimeException("Sumber laporan [{$source}] tidak ditemukan.");
        }

        $labels = collect($this->registry->fields($source))->keyBy('key');
        $columns = array_values(array_filter($columns, fn (string $key) => $labels->has($key)));

        if ($columns === []) {
            throw new RuntimeException('Pilih minimal satu kolom untuk laporan.');
        }

        $relations = collect($columns)
            ->filter(fn (string $key) => str_contains($key, '.'))
            ->map(fn (string $key) => Str::before($key, '.'))
            ->unique()
            ->values()
            ->all();

        $headers = array_map(fn (string $key) => $labels[$key]['label'], $columns);

        $rows = $definition['model']::query()
            ->with($relations)
            ->limit(500)
            ->get()
            ->map(fn ($model) => array_map(fn (string $key) => $this->value($model, $key), $columns))
            ->all();

        return ['headers' => $headers, 'rows' => $rows];
    }

    protected function value($model, string $key): mixed
    {
        if (! str_contains($key, '.')) {
            return data_get($model, $key);
        }

        [$relation, $attribute] = explode('.', $key, 2);
        $related = $model->{$relation};

        if ($related instanceof \Illuminate\Support\Collection) {
            return $related->pluck($attribute)->implode(', ');
        }

        return data_get($related, $attribute);
    }
}
