<?php

namespace Modules\Datatable\Support;

use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

/**
 * Builds a Yajra server-side DataTable JSON response for a registered dataset.
 */
class ServerSideTable
{
    public function __construct(protected DatatableRegistry $registry) {}

    public function json(string $key): JsonResponse
    {
        $dataset = $this->registry->get($key);

        abort_if($dataset === null, 404, "Dataset [{$key}] tidak ditemukan.");

        if ($permission = $dataset['permission']) {
            abort_unless(auth()->user()?->can($permission), 403);
        }

        $table = DataTables::eloquent(($dataset['query'])());

        foreach ($dataset['columns'] as $column) {
            if (! empty($column['add'])) {
                $table->addColumn($column['data'], $column['add']);
            }

            if (! empty($column['render'])) {
                $table->editColumn($column['data'], $column['render']);
            }
        }

        return $table->toJson();
    }
}
