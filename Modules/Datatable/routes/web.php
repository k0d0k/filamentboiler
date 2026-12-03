<?php

use Illuminate\Support\Facades\Route;
use Modules\Datatable\Http\Controllers\ServerSideController;

/*
|--------------------------------------------------------------------------
| Server-side DataTables (Yajra)
|--------------------------------------------------------------------------
| A single JSON endpoint drives every registered dataset. Authentication is
| enforced per dataset through its optional permission slug.
*/

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('datatables/{dataset}', ServerSideController::class)->name('datatables.server-side');
});
