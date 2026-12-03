<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\Filament\TenantPanelProvider::class,

    // Boots the modular monolith: registers every provider in config/modules.php
    Modules\Core\Providers\ModuleServiceProvider::class,
];
