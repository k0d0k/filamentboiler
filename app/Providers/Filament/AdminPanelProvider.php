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

/**
 * Central (landlord) panel: Super Admin & Operator.
 */
class AdminPanelProvider extends PanelProvider
{
    use ConfiguresPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->discoverModules(
            $panel
                ->default()
                ->id('admin')
                ->path('admin')
                ->login()
                ->profile()
                ->brandName('LBA Cloud')
                ->font('Inter')
                ->colors([
                    'primary' => Skin::toFilamentColors() ?: Color::Indigo,
                    'success' => Color::Emerald,
                    'danger' => Color::Rose,
                    'warning' => Color::Amber,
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
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
        ];
    }
}
