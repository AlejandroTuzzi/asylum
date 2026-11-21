@extends('site.layout')

@php
    $facts = array_filter([
        __('Cliente') => $work->client,
        __('Ciudad y país') => collect([$work->city, $work->country])->filter()->implode(', '),
        __('Año') => $work->year,
        __('Tipo') => $work->service?->tr('title'),
        __('Superficie') => $work->surface_m2 ? number_format($work->surface_m2, 0, ',', '.') . ' m²' : null,
        __('Duración') => $work->tr('duration'),
        __('Materiales') => $work->tr('materials'),
    ]);
    $process = collect($work->process_images ?? [])->filter(fn ($p) => filled($p['image'] ?? null))->values();
    $lightboxItems = $process->map(fn ($p) => ['src' => media_url($p['image']), 'caption' => localized($p['caption'] ?? null), 'alt' => localized($p['caption'] ?? null) ?? $work->tr('title')])->values();
    $embed = \App\Support\Video::embedUrl($work->video_url);
    $vertical = $work->video_orientation === 'vertical';
@endphp

@section('content')
    <article>
        <header class="pt-12 pb-10 sm:pt-16">
            <div class="container-site">
                <a href="{{ lroute('works') }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-ink">
                    <x-ico name="arrow-left" class="size-4" /> {{ __('Obras') }}
                </a>
                @if ($work->client)
                    <p class="eyebrow reveal mt-8 text-ink">{{ $work->client }}</p>
                @endif
                <h1 class="display reveal mt-4 max-w-5xl text-5xl text-balance sm:text-6xl lg:text-7xl" style="--delay: 60ms">{{ $work->tr('title') }}</h1>
                @if ($work->tr('subtitle'))
                    <p class="lead reveal mt-6 max-w-3xl" style="--delay: 120ms">{{ $work->tr('subtitle') }}</p>
                @endif
            </div>
        </header>

        <div class="container-site">
            <div class="reveal relative aspect-[16/9] overflow-hidden rounded-[2rem] bg-paper-2">
                <x-img :path="$work->cover_image" :alt="$work->tr('title')" eager sizes="(min-width: 1400px) 1300px, 100vw" class="absolute inset-0 size-full object-cover" />
            </div>
        </div>

        <div class="container-site grid gap-14 py-16 lg:grid-cols-12 lg:py-24">
            {{-- Ficha --}}
            <aside class="lg:col-span-4">
                <dl class="sticky top-28 divide-y divide-line rounded-3xl border border-line bg-white/50 p-2">
                    @foreach ($facts as $label => $value)
                        <div class="flex justify-between gap-4 px-5 py-3.5 text-sm">
                            <dt class="text-muted">{{ $label }}</dt>
                            <dd class="text-right font-semibold">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </aside>

            {{-- Relato: desafío → idea → proceso → resultado --}}
            <div class="space-y-14 lg:col-span-8">
                @foreach (['challenge' => __('El desafío'), 'idea' => __('La idea'), 'process' => __('Cómo lo hicimos'), 'result' => __('El resultado')] as $field => $label)
                    @if ($work->tr($field))
                        <section class="reveal grid gap-4 sm:grid-cols-[10rem_1fr] sm:gap-10">
                            <h2 class="eyebrow pt-1.5 text-ink">{{ $label }}</h2>
                            <p class="text-xl leading-relaxed text-ink-2 sm:text-2xl sm:leading-relaxed">{{ $work->tr($field) }}</p>
                        </section>
                    @endif
                @endforeach

                @if ($work->tr('quote'))
                    <figure class="reveal rounded-3xl bg-ink p-8 text-paper sm:p-12">
                        <blockquote class="display text-2xl leading-snug sm:text-3xl"><span class="text-accent">«</span>{{ $work->tr('quote') }}<span class="text-accent">»</span></blockquote>
                        @if ($work->quote_author)
                            <figcaption class="mt-6 text-paper/70">{{ $work->quote_author }}@if ($work->quote_role) · {{ $work->quote_role }}@endif</figcaption>
                        @endif
                    </figure>
                @endif
            </div>
        </div>

        {{-- Fotos de proceso --}}
        @if ($process->isNotEmpty())
            <section class="pb-16 lg:pb-24" x-data>
                <div class="container-site">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($process as $i => $photo)
                            <figure class="reveal {{ $i === 0 && $process->count() > 3 ? 'sm:col-span-2 lg:row-span-2' : '' }}" style="--delay: {{ $i % 3 * 80 }}ms">
                                <button type="button" class="group relative block w-full overflow-hidden rounded-3xl bg-paper-2 {{ $i === 0 && $process->count() > 3 ? 'aspect-[4/3] lg:aspect-auto lg:h-full' : 'aspect-[4/3]' }}"
                                        x-on:click="$store.lightbox.show(@js($lightboxItems), {{ $i }})" aria-label="{{ __('Ampliar foto') }}">
                                    <x-img :path="$photo['image']" :alt="localized($photo['caption'] ?? null) ?? $work->tr('title')" sizes="(min-width: 1024px) 33vw, 100vw"
                                           class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105" />
                                </button>
                                @if (localized($photo['caption'] ?? null))
                                    <figcaption class="mt-3 text-sm text-muted">{{ localized($photo['caption']) }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Video --}}
        @if ($embed)
            <section class="bg-ink py-16 text-paper lg:py-24">
                <div class="container-site">
                    <div class="mx-auto overflow-hidden rounded-3xl bg-black {{ $vertical ? 'aspect-[9/16] max-w-sm' : 'aspect-video max-w-5xl' }}">
                        <iframe src="{{ $embed }}" title="{{ $work->tr('title') }} – video" loading="lazy" class="size-full"
                                allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                    </div>
                </div>
            </section>
        @endif

        {{-- Galería vinculada --}}
        @if ($work->galleryItems->where('is_published', true)->isNotEmpty())
            <section class="py-16">
                <div class="container-site">
                    @include('site.partials.gallery-grid', ['items' => $work->galleryItems->where('is_published', true)->values()])
                </div>
            </section>
        @endif

        {{-- Créditos --}}
        @if (! empty($work->credits))
            <div class="container-site pb-16">
                <p class="text-sm text-muted">
                    <span class="font-semibold text-ink">{{ __('Créditos') }}:</span>
                    Asylum
                    @foreach ($work->credits as $credit)
                        · {{ $credit['name'] ?? '' }}@if (! empty($credit['handle'])) (<a class="underline" href="https://instagram.com/{{ ltrim($credit['handle'], '@') }}" target="_blank" rel="noopener">{{ '@' . ltrim($credit['handle'], '@') }}</a>)@endif
                    @endforeach
                </p>
            </div>
        @endif
    </article>

    @include('site.partials.cta', ['title' => st('works.case_closing', __('¿Querés una obra así?')), 'image' => $work->cover_image])

    @if ($related->isNotEmpty())
        <section class="py-20 sm:py-24">
            <div class="container-site">
                <h2 class="h-section reveal">{{ __('Obras relacionadas') }}</h2>
                <div class="mt-12 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $work)
                        @include('site.partials.work-card', ['work' => $work])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
