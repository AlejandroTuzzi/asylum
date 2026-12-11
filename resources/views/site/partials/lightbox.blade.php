{{-- Visor a pantalla completa para fotos y videos (YouTube/Vimeo, horizontales o verticales) --}}
<div x-data x-show="$store.lightbox.open" x-cloak
     x-transition.opacity.duration.300ms
     x-on:keydown.escape.window="$store.lightbox.close()"
     x-on:keydown.arrow-right.window="$store.lightbox.open && $store.lightbox.next()"
     x-on:keydown.arrow-left.window="$store.lightbox.open && $store.lightbox.prev()"
     class="fixed inset-0 z-[90] flex items-center justify-center bg-ink/95 p-4 backdrop-blur-sm sm:p-10"
     role="dialog" aria-modal="true" aria-label="{{ __('Visor') }}"
     x-on:click.self="$store.lightbox.close()">

    <template x-if="$store.lightbox.open">
        <figure class="flex max-h-full w-full flex-col items-center justify-center gap-4" x-on:click.self="$store.lightbox.close()">
            <template x-if="$store.lightbox.item.type === 'video'">
                <div class="w-full overflow-hidden rounded-2xl bg-black shadow-2xl"
                     :class="$store.lightbox.item.vertical ? 'aspect-[9/16] max-h-[82vh] max-w-[calc(82vh*9/16)]' : 'aspect-video max-w-6xl'">
                    <iframe :src="$store.lightbox.item.embed" class="size-full" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen
                            :title="$store.lightbox.item.title || @js(__('Video'))" loading="lazy"></iframe>
                </div>
            </template>
            <template x-if="$store.lightbox.item.type !== 'video'">
                <img :src="$store.lightbox.item.src" :alt="$store.lightbox.item.alt || ''" class="max-h-[82vh] w-auto max-w-full rounded-xl object-contain shadow-2xl">
            </template>
            <figcaption class="max-w-2xl text-center text-sm text-paper/75" x-show="$store.lightbox.item.caption" x-text="$store.lightbox.item.caption"></figcaption>
        </figure>
    </template>

    <button type="button" class="absolute top-4 right-4 grid size-12 place-items-center rounded-full bg-paper/10 text-paper transition hover:bg-paper/20" x-on:click="$store.lightbox.close()" aria-label="{{ __('Cerrar') }}">
        <x-ico name="close" class="size-6" />
    </button>
    <template x-if="$store.lightbox.items.length > 1">
        <div>
            <button type="button" class="absolute top-1/2 left-3 grid size-12 -translate-y-1/2 place-items-center rounded-full bg-paper/10 text-paper transition hover:bg-paper/20" x-on:click="$store.lightbox.prev()" aria-label="{{ __('Anterior') }}">
                <x-ico name="arrow-left" class="size-6" />
            </button>
            <button type="button" class="absolute top-1/2 right-3 grid size-12 -translate-y-1/2 place-items-center rounded-full bg-paper/10 text-paper transition hover:bg-paper/20" x-on:click="$store.lightbox.next()" aria-label="{{ __('Siguiente') }}">
                <x-ico name="arrow" class="size-6" />
            </button>
            <p class="absolute bottom-5 left-1/2 -translate-x-1/2 text-xs tracking-widest text-paper/60" x-text="($store.lightbox.index + 1) + ' / ' + $store.lightbox.items.length"></p>
        </div>
    </template>
</div>
