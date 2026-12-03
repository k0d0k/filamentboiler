@props([
    'src' => null,
    'alt' => '',
    'size' => 'h-10 w-10',
])

@if (filled($src))
    <button
        type="button"
        class="cursor-zoom-in rounded focus:outline-none focus:ring-2 focus:ring-primary-500"
        x-on:click="$dispatch('open-image', { src: @js($src), alt: @js($alt) })"
        title="Klik untuk memperbesar"
    >
        <img src="{{ $src }}" alt="{{ $alt }}" class="{{ $size }} rounded object-cover" loading="lazy" />
    </button>
@else
    <span class="inline-flex {{ $size }} items-center justify-center rounded bg-gray-100 text-xs text-gray-400 dark:bg-white/10">
        —
    </span>
@endif
