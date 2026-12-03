@php($heroicon = \Modules\Menu\Support\IconLibrary::resolve($icon ?? null))

<div class="flex items-center gap-3">
    @if ($heroicon)
        <span
            class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400"
        >
            <x-filament::icon :icon="$heroicon" class="h-6 w-6" />
        </span>
        <span class="font-mono text-sm text-gray-600 dark:text-gray-300">{{ $icon }}</span>
    @else
        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 text-gray-400 dark:bg-white/5">
            <x-filament::icon icon="heroicon-o-question-mark-circle" class="h-6 w-6" />
        </span>
        <span class="text-sm text-gray-400">{{ __('menu::menu.no_icon') }}</span>
    @endif
</div>
