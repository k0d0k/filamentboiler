<?php

namespace Modules\Generator\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\Models\User;
use Modules\Generator\Support\ModelGenerator;
use Modules\Generator\Support\ReportBuilder;
use Modules\Generator\Support\ReportRegistry;

class GeneratorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModelGenerator::class);
        $this->app->singleton(ReportRegistry::class);
        $this->app->singleton(ReportBuilder::class);
    }

    public function boot(): void
    {
        $this->registerReportSources();
    }

    /**
     * Registers the data sources available inside the Report Generator. Each
     * source declares its own columns plus the relations (with their columns)
     * that can be dragged into a report.
     */
    protected function registerReportSources(): void
    {
        $registry = $this->app->make(ReportRegistry::class);

        $registry->register(
            'users',
            'Pengguna',
            User::class,
            [
                'id' => 'ID',
                'name' => 'Nama',
                'username' => 'Username',
                'email' => 'Email',
                'phone' => 'Telepon',
                'is_active' => 'Aktif',
                'last_login_at' => 'Login Terakhir',
                'created_at' => 'Dibuat',
            ],
            [
                'roles' => [
                    'label' => 'Role',
                    'columns' => ['name' => 'Nama Role'],
                ],
            ],
        );
    }
}
