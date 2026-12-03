<?php

use Illuminate\Support\Facades\Route;
use Modules\Appearance\Http\Controllers\AppearanceController;

/*
|--------------------------------------------------------------------------
| Appearance routes
|--------------------------------------------------------------------------
| Small GET endpoints that persist the chosen language / skin / colour mode
| and bounce the user back to where they were.
*/

Route::middleware(['web'])->prefix('appearance')->name('appearance.')->group(function (): void {
    Route::get('locale/{locale}', [AppearanceController::class, 'locale'])->name('locale');
    Route::get('skin/{skin}', [AppearanceController::class, 'skin'])->name('skin');
    Route::get('mode/{mode}', [AppearanceController::class, 'mode'])->name('mode');
});
