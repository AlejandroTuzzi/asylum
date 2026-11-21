{{-- 2 · Franja de confianza --}}
<section id="trust" class="border-b border-line bg-paper py-10 sm:py-12">
    <div class="container-site flex flex-col gap-8 lg:flex-row lg:items-center lg:gap-16">
        <div class="shrink-0">
            @if (st('home.trust_eyebrow'))
                <p class="eyebrow text-ink">{{ st('home.trust_eyebrow') }}</p>
            @endif
            <p class="mt-2 text-sm text-muted">{{ st('home.trust_intro', __('Trabajamos con')) }}</p>
        </div>

        @if ($trustClients->isNotEmpty())
            <div class="marquee relative min-w-0 flex-1 overflow-hidden">
                <ul class="marquee__track flex w-max items-center gap-14 pr-14">
                    @foreach ([1, 2] as $copy)
                        @foreach ($trustClients as $client)
                            <li @if ($copy === 2) aria-hidden="true" @endif class="flex shrink-0 items-center">
                                @if ($client->logo)
                                    <img src="{{ media_url($client->logo) }}" alt="{{ $copy === 1 ? $client->name : '' }}" loading="lazy"
                                         class="h-9 w-auto max-w-[150px] object-contain opacity-60 grayscale transition hover:opacity-100 hover:grayscale-0 sm:h-10">
                                @else
                                    <span class="display text-lg whitespace-nowrap text-ink/55 sm:text-xl">{{ $client->name }}</span>
                                @endif
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
