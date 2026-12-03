<?php

namespace App\Providers\Filament;

use App\Providers\Filament\Concerns\ConfiguresPanel;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Core\Support\Skin;
use Modules\Menu\Support\MenuBuilder;
use Modules\Tenant\Http\Middleware\InitializeTenancy;

/**
 * Tenant panel: one database per school. The tenant is resolved from the host /
 * ?tenant= / session and the default connection is swapped before auth runs.
 */
class TenantPanelProvider extends PanelProvider
{
    use ConfiguresPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->discoverModules(
            $panel
                ->id('tenant')
                ->path('app')
                ->login()
                ->profile()
                ->brandName('LBA Cloud — Sekolah')
                ->font('Inter')
                ->colors([
                    'primary' => Skin::toFilamentColors() ?: Color::Emerald,
                    'gray' => Color::Slate,
                ])
                ->viteTheme('resources/css/filament/admin/theme.css')
                ->sidebarCollapsibleOnDesktop()
                ->navigation(fn (NavigationBuilder $builder) => app(MenuBuilder::class)->build($builder))
                ->pages([
                    Dashboard::class,
                ])
                ->widgets([
                    AccountWidget::class,
                ])
                ->middleware($this->middleware())
                ->authMiddleware([
                    Authenticate::class,
                ])
        );
    }

    /**
     * @return array<int, class-string>
     */
    protected function middleware(): array
    {
        return [
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            AuthenticateSession::class,
            ShareErrorsFromSession::class,
            PreventRequestForgery::class,
            SubstituteBindings::class,
            // Swap to the tenant database once the session is available.
            InitializeTenancy::class,
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
        ];
    }
}
