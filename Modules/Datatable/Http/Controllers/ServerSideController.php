<?php

namespace Modules\Datatable\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Datatable\Support\ServerSideTable;

class ServerSideController extends Controller
{
    public function __invoke(string $dataset, ServerSideTable $table): JsonResponse
    {
        return $table->json($dataset);
    }
}
