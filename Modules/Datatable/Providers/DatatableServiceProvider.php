<?php

namespace Modules\Datatable\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\ServiceProvider;
use Modules\Acl\Support\PermissionRegistry;
use Modules\Core\Models\User;
use Modules\Datatable\Support\DatatableRegistry;
use Modules\Datatable\Support\ServerSideTable;

class DatatableServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DatatableRegistry::class);
        $this->app->singleton(ServerSideTable::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->app->make(PermissionRegistry::class)->register('core', 'user', 'User');

        // A single global lightbox so any image anywhere can be enlarged.
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => view('datatable::components.image-modal')->render(),
        );

        $this->registerDatasets();
    }

    protected function registerDatasets(): void
    {
        $registry = $this->app->make(DatatableRegistry::class);

        $registry->register(
            'users',
            'Pengguna',
            fn () => User::query()->with('roles'),
            [
                ['data' => 'id', 'title' => 'ID'],
                [
                    'data' => 'avatar',
                    'title' => 'Foto',
                    'render' => fn (User $row) => view('datatable::components.image', [
                        'src' => filled($row->avatar) ? asset('storage/'.$row->avatar) : null,
                    ])->render(),
                ],
                ['data' => 'name', 'title' => 'Nama'],
                ['data' => 'username', 'title' => 'Username'],
                ['data' => 'email', 'title' => 'Email'],
                [
                    'data' => 'roles',
                    'title' => 'Role',
                    'add' => fn (User $row) => $row->roles->pluck('name')->implode(', '),
                ],
                ['data' => 'created_at', 'title' => 'Dibuat'],
            ],
            'core.user.read',
        );
    }
}
