<div
    x-data="{ open: false, src: null, alt: '' }"
    x-on:open-image.window="open = true; src = $event.detail.src; alt = $event.detail.alt || ''"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    x-transition.opacity
    class="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 p-6"
    x-on:click.self="open = false"
    role="dialog"
    aria-modal="true"
>
    <button
        type="button"
        class="absolute end-5 top-5 text-3xl leading-none text-white/70 hover:text-white"
        x-on:click="open = false"
        aria-label="Tutup"
    >
        &times;
    </button>

    <img
        :src="src"
        :alt="alt"
        class="max-h-[90vh] max-w-[90vw] rounded-xl shadow-2xl"
        x-on:click.stop
    />
</div>
