<?php

namespace Modules\Appearance\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Appearance\Http\Middleware\SetAppearance;

/**
 * Language, direction (RTL), skins and colour modes.
 */
class AppearanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Push the locale/RTL middleware onto the whole web stack.
        $this->app->make(Kernel::class)->pushMiddleware(SetAppearance::class);

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        // Inject the active skin + direction into every panel page, and the
        // language/skin/mode dropdown into the top bar.
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => view('appearance::head.appearance')->render(),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::TOPBAR_END,
            fn (): string => view('appearance::topbar.preferences')->render(),
        );
    }
}
