{{-- 4 · ¿Qué necesita tu espacio? --}}
@if ($services->isNotEmpty())
    <section id="services" class="bg-ink py-20 text-paper sm:py-28">
        <div class="container-site">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="h-section reveal max-w-2xl">{{ st('home.services_title', __('¿Qué necesita tu espacio?')) }}</h2>
                <a href="{{ lroute('brands') }}" class="link-arrow reveal shrink-0 text-paper">{{ __('Ver los servicios') }} <x-ico name="arrow" class="size-4" /></a>
            </div>

            <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $i => $service)
                    <a href="{{ lroute('brands') }}#{{ $service->key }}"
                       class="card-work reveal group relative flex aspect-[3/4] flex-col justify-end overflow-hidden rounded-3xl {{ $service->is_highlighted ? '' : 'lg:opacity-90' }}"
                       style="--delay: {{ $i * 90 }}ms">
                        <x-img :path="$service->image" :alt="$service->tr('title')" sizes="(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw" class="absolute inset-0 -z-0 size-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/40 to-transparent"></div>
                        <div class="relative p-6 sm:p-7">
                            <span class="text-xs font-semibold tracking-[0.16em] text-paper/60">0{{ $i + 1 }}</span>
                            <h3 class="display mt-2 text-2xl">{{ $service->tr('title') }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-paper/75">{{ $service->tr('card_text') }}</p>
                            <span class="mt-5 inline-flex size-10 items-center justify-center rounded-full border border-paper/30 transition duration-500 group-hover:border-accent group-hover:bg-accent">
                                <x-ico name="arrow" class="size-4" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
