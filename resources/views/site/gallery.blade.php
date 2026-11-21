@extends('site.layout')

@section('content')
    @include('site.partials.page-header', [
        'eyebrow' => __('Galería'),
        'title' => st('works.gallery_title', __('Galería')),
        'intro' => st('works.gallery_intro'),
    ])

    <section class="pb-24" x-data="filterGrid">
        <div class="container-site">
            <div class="mb-10 flex flex-wrap gap-2 border-b border-line pb-6" role="tablist">
                @php
                    $filters = collect(['all' => __('Todo'), 'image' => __('Fotos'), 'video' => __('Videos')])
                        ->merge($services->mapWithKeys(fn ($s) => [$s->key => $s->tr('title')]));
                @endphp
                @foreach ($filters as $key => $label)
                    <button type="button" role="tab" x-on:click="set(@js($key))" :aria-selected="active === @js($key)"
                            class="rounded-full border px-4 py-2 text-sm font-medium transition"
                            :class="active === @js($key) ? 'border-ink bg-ink text-paper' : 'border-line hover:border-ink'">{{ $label }}</button>
                @endforeach
            </div>

            @if ($items->isEmpty())
                <p class="py-24 text-center text-lg text-muted">{{ __('Muy pronto vas a ver acá fotos y videos de nuestras obras.') }}</p>
            @else
                @include('site.partials.gallery-grid', ['items' => $items, 'filterable' => true])
            @endif
        </div>
    </section>

    @include('site.partials.cta', ['title' => st('works.closing_title', __('¿Tu espacio puede ser la próxima?'))])
@endsection
