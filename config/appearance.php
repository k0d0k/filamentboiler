<?php

/*
|--------------------------------------------------------------------------
| Appearance
|--------------------------------------------------------------------------
|
| Languages (with automatic RTL), colour modes and the six ready-to-use
| skins. Each skin is a full Tailwind-style colour ramp so the whole UI
| (buttons, links, charts, focus rings...) re-themes instantly.
|
*/

return [
    /*
    | Default language when the user has not chosen one yet.
    */
    'default_locale' => env('APP_LOCALE', 'id'),

    /*
    | Supported languages. `dir` drives the RTL / LTR layout direction.
    */
    'locales' => [
        'id' => ['label' => 'Bahasa Indonesia', 'short' => 'ID', 'flag' => '🇮🇩', 'dir' => 'ltr'],
        'en' => ['label' => 'English', 'short' => 'EN', 'flag' => '🇬🇧', 'dir' => 'ltr'],
        'ar' => ['label' => 'العربية', 'short' => 'AR', 'flag' => '🇸🇦', 'dir' => 'rtl'],
    ],

    /*
    | Colour mode options exposed in the UI.
    */
    'modes' => [
        'light' => 'Terang',
        'dark' => 'Gelap',
        'system' => 'Sistem',
    ],

    /*
    | Six curated skins - clean, elegant, modern & premium.
    | Values are full colour ramps (50 -> 950) used to build both the Filament
    | palette and the runtime CSS variables.
    */
    'skins' => [
        'white' => [
            'label' => 'White',
            'description' => 'Putih bersih & minimalis',
            'primary' => [
                50 => '#f8fafc', 100 => '#f1f5f9', 200 => '#e2e8f0', 300 => '#cbd5e1',
                400 => '#94a3b8', 500 => '#64748b', 600 => '#475569', 700 => '#334155',
                800 => '#1e293b', 900 => '#0f172a', 950 => '#020617',
            ],
        ],
        'hijau' => [
            'label' => 'Hijau',
            'description' => 'Hijau elegan & natural',
            'primary' => [
                50 => '#f0fdf4', 100 => '#dcfce7', 200 => '#bbf7d0', 300 => '#86efac',
                400 => '#4ade80', 500 => '#22c55e', 600 => '#16a34a', 700 => '#15803d',
                800 => '#166534', 900 => '#14532d', 950 => '#052e16',
            ],
        ],
        'baby_blue' => [
            'label' => 'Baby Blue',
            'description' => 'Biru muda lembut & modern',
            'primary' => [
                50 => '#eff6ff', 100 => '#dbeafe', 200 => '#bfdbfe', 300 => '#93c5fd',
                400 => '#60a5fa', 500 => '#3b82f6', 600 => '#2563eb', 700 => '#1d4ed8',
                800 => '#1e40af', 900 => '#1e3a8a', 950 => '#172554',
            ],
        ],
        'teal' => [
            'label' => 'Teal',
            'description' => 'Teal kalem & premium',
            'primary' => [
                50 => '#f0fdfa', 100 => '#ccfbf1', 200 => '#99f6e4', 300 => '#5eead4',
                400 => '#2dd4bf', 500 => '#14b8a6', 600 => '#0d9488', 700 => '#0f766e',
                800 => '#115e59', 900 => '#134e4a', 950 => '#042f2e',
            ],
        ],
        'merah_maroon' => [
            'label' => 'Merah Maroon',
            'description' => 'Maroon mewah & berkelas',
            'primary' => [
                50 => '#fef2f2', 100 => '#fee2e2', 200 => '#fecaca', 300 => '#fca5a5',
                400 => '#f87171', 500 => '#b91c1c', 600 => '#991b1b', 700 => '#7f1d1d',
                800 => '#651616', 900 => '#4c1111', 950 => '#2b0909',
            ],
        ],
        'hijau_tua' => [
            'label' => 'Hijau Botol',
            'description' => 'Hijau tua eksklusif & mewah',
            'primary' => [
                50 => '#f0fdf4', 100 => '#dcfce7', 200 => '#bbf7d0', 300 => '#86efac',
                400 => '#4ade80', 500 => '#059669', 600 => '#047857', 700 => '#065f46',
                800 => '#064e3b', 900 => '#053b2c', 950 => '#022c22',
            ],
        ],
    ],

    /*
    | Skin used when the user has not picked one.
    */
    'default_skin' => env('APPEARANCE_DEFAULT_SKIN', 'hijau'),

    /*
    | Default colour mode: light | dark | system
    */
    'default_mode' => env('APPEARANCE_DEFAULT_MODE', 'system'),
];
