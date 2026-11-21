@extends('site.layout')

@section('content')
    @include('site.partials.page-header', [
        'eyebrow' => __('Obras'),
        'title' => st('works.title', __('Obras')),
        'intro' => st('works.intro'),
    ])

    <section class="pb-24" x-data="filterGrid">
        <div class="container-site">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-6">
                <div class="-mx-1 flex flex-wrap gap-2" role="tablist" aria-label="{{ __('Filtrar obras') }}">
                    @php
                        $filters = collect(['all' => __('Todas')])
                            ->merge($services->mapWithKeys(fn ($s) => [$s->key => $s->tr('title')]));
                        if ($hasBrazil) { $filters->put('brasil', __('Brasil')); }
                    @endphp
                    @foreach ($filters as $key => $label)
                        <button type="button" role="tab" x-on:click="set(@js($key))" :aria-selected="active === @js($key)"
                                class="rounded-full border px-4 py-2 text-sm font-medium transition"
                                :class="active === @js($key) ? 'border-ink bg-ink text-paper' : 'border-line hover:border-ink'">{{ $label }}</button>
                    @endforeach
                </div>
                @if ($galleryCount)
                    <a href="{{ lroute('gallery') }}" class="link-arrow text-sm">{{ __('Ver galería de fotos y videos') }} <x-ico name="arrow" class="size-4" /></a>
                @endif
            </div>

            @if ($works->isEmpty())
                <p class="py-24 text-center text-lg text-muted">{{ __('Muy pronto vas a ver acá nuestras obras.') }}</p>
            @else
                <div class="mt-12 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($works as $work)
                        <div x-show="visible(@js(trim(($work->service?->key ?? '') . ($work->isBrazil() ? ' brasil' : ''))))"
                             x-transition:enter="transition duration-500" x-transition:enter-start="opacity-0 translate-y-3">
                            @include('site.partials.work-card', ['work' => $work])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('site.partials.cta', ['title' => st('works.closing_title', __('¿Tu espacio puede ser la próxima?'))])
@endsection
