@php
    use Filament\Support\Icons\Heroicon;
    use Modules\Appearance\Support\Appearance;

    $locales = Appearance::locales();
    $skins = Appearance::skins();
    $currentLocale = Appearance::locale();
    $currentSkin = Appearance::skin();
    $currentMode = Appearance::mode();
@endphp

<div
    x-data="{ open: false }"
    x-on:click.outside="open = false"
    class="fi-appearance-switcher relative"
>
    <button
        type="button"
        x-on:click="open = ! open"
        class="fi-icon-btn inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-white/5"
        title="{{ __('appearance::appearance.title') }}"
    >
        <x-filament::icon :icon="Heroicon::OutlinedSwatch" class="h-5 w-5" />
    </button>

    <div
        x-show="open"
        x-transition
        x-cloak
        class="absolute end-0 z-50 mt-2 w-72 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl dark:border-white/10 dark:bg-gray-900"
    >
        {{-- Language --}}
        <div class="border-b border-gray-100 px-4 py-3 dark:border-white/10">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                {{ __('appearance::appearance.language') }}
            </p>
            <div class="flex flex-wrap gap-1.5">
                @foreach ($locales as $code => $meta)
                    <a
                        href="{{ route('appearance.locale', $code) }}"
                        @class([
                            'rounded-lg px-2.5 py-1.5 text-xs font-medium transition',
                            'bg-primary-600 text-white' => $code === $currentLocale,
                            'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-white/5 dark:text-gray-200 dark:hover:bg-white/10' => $code !== $currentLocale,
                        ])
                    >
                        {{ $meta['flag'] ?? '' }} {{ $meta['short'] ?? strtoupper($code) }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Colour mode --}}
        <div class="border-b border-gray-100 px-4 py-3 dark:border-white/10">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                {{ __('appearance::appearance.mode') }}
            </p>
            <div
                class="flex gap-1.5"
                x-data="{ mode: localStorage.getItem('filament:theme:mode') || @js($currentMode) }"
            >
                @foreach (['light' => 'Terang', 'dark' => 'Gelap', 'system' => 'Sistem'] as $mode => $label)
                    <button
                        type="button"
                        x-on:click="
                            mode = '{{ $mode }}';
                            localStorage.setItem('filament:theme:mode', '{{ $mode }}');
                            const isDark = '{{ $mode }}' === 'dark' || ('{{ $mode }}' === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                            document.documentElement.classList.toggle('dark', isDark);
                        "
                        @class([
                            'flex-1 rounded-lg px-2.5 py-1.5 text-xs font-medium transition',
                        ])
                        ::class="mode === '{{ $mode }}'
                            ? 'bg-primary-600 text-white'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-white/5 dark:text-gray-200 dark:hover:bg-white/10'"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Skin --}}
        <div class="px-4 py-3">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                {{ __('appearance::appearance.skin') }}
            </p>
            <div class="grid grid-cols-3 gap-2">
                @foreach ($skins as $key => $skin)
                    <a
                        href="{{ route('appearance.skin', $key) }}"
                        class="group flex flex-col items-center gap-1 rounded-lg border p-2 text-center transition
                            {{ $key === $currentSkin ? 'border-primary-500 ring-1 ring-primary-500' : 'border-gray-200 hover:border-gray-300 dark:border-white/10 dark:hover:border-white/20' }}"
                        title="{{ $skin['description'] ?? $skin['label'] }}"
                    >
                        <span class="flex h-6 w-6 overflow-hidden rounded-full ring-1 ring-black/5">
                            @foreach ([300, 500, 700] as $shade)
                                <span class="h-full w-1/3" style="background: {{ $skin['primary'][$shade] ?? '#999' }}"></span>
                            @endforeach
                        </span>
                        <span class="text-[10px] font-medium text-gray-600 dark:text-gray-300">
                            {{ $skin['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
