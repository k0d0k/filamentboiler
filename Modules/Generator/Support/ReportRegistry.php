<?php

namespace Modules\Generator\Support;

/**
 * Registry of models that can be used as the base of a report, together with
 * their columns and the relations they can pull columns from.
 */
class ReportRegistry
{
    /**
     * @var array<string, array{
     *     label: string,
     *     model: class-string,
     *     columns: array<string, string>,
     *     relations: array<string, array{label: string, columns: array<string, string>}>
     * }>
     */
    protected array $sources = [];

    /**
     * @param  class-string  $model
     * @param  array<string, string>  $columns
     * @param  array<string, array{label: string, columns: array<string, string>}>  $relations
     */
    public function register(string $key, string $label, string $model, array $columns, array $relations = []): void
    {
        $this->sources[$key] = compact('label', 'model', 'columns', 'relations');
    }

    /**
     * @return array<string, array{label: string, model: class-string, columns: array, relations: array}>|null
     */
    public function get(string $key): ?array
    {
        return $this->sources[$key] ?? null;
    }

    /**
     * @return array<string, string>
     */
    public function options(): array
    {
        return collect($this->sources)->mapWithKeys(fn (array $source, string $key) => [$key => $source['label']])->all();
    }

    /**
     * Flattened, drag-and-drop friendly field list for a source.
     *
     * @return array<int, array{key: string, label: string, group: string}>
     */
    public function fields(string $key): array
    {
        $source = $this->get($key);

        if (! $source) {
            return [];
        }

        $fields = collect($source['columns'])
            ->map(fn (string $label, string $column) => [
                'key' => $column,
                'label' => $label,
                'group' => $source['label'],
            ]);

        foreach ($source['relations'] as $relation => $meta) {
            foreach ($meta['columns'] as $column => $label) {
                $fields->push([
                    'key' => $relation.'.'.$column,
                    'label' => $meta['label'].': '.$label,
                    'group' => $meta['label'],
                ]);
            }
        }

        return $fields->values()->all();
    }
}
