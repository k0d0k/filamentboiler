<?php

/*
|--------------------------------------------------------------------------
| Modular Monolith Registry
|--------------------------------------------------------------------------
|
| Every module lives inside the "Modules" directory and is PSR-4 autoloaded
| through the `Modules\` namespace (see composer.json). Each module ships its
| own ServiceProvider, routes, migrations, translations and Filament
| components. Toggle a module off here and it will be skipped entirely by
| the ModuleManager.
|
*/

return [
    /*
    | Root directory that holds every module.
    */
    'path' => base_path('Modules'),

    /*
    | Enabled modules. Order matters: providers are registered top-to-bottom,
    | so foundation modules (Core) must come before feature modules.
    */
    'enabled' => [
        'Core',
        'Acl',
        'Audit',
        'Appearance',
        'Menu',
        'Tenant',
        'Datatable',
        'Generator',
        'School',
    ],

    /*
    | Filesystem cache used by `module:list` and by the ModuleManager when
    | resolving module metadata. Disable when developing new modules.
    */
    'cache' => false,
];
