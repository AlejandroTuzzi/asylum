@extends('site.layout')

@section('content')
    <section class="pt-12 pb-20 sm:pt-16 sm:pb-28">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <div class="reveal sticky top-28 aspect-[4/5] overflow-hidden rounded-[2rem] bg-paper-2">
                    <x-img :path="setting('about.portrait') ?? setting('home.lucas_image')" :alt="__('Lucas «Asylum» Bertone')" eager sizes="(min-width: 1024px) 40vw, 100vw" class="absolute inset-0 size-full object-cover" />
                </div>
            </div>
            <div class="lg:col-span-7">
                <p class="eyebrow reveal text-ink">{{ __('Sobre Asylum') }}</p>
                <h1 class="display reveal mt-4 text-5xl text-balance sm:text-6xl lg:text-7xl" style="--delay: 60ms">{{ st('about.title', __('Un artista que lo da todo en cada obra.')) }}</h1>
                <div class="prose-site reveal mt-10 text-xl" style="--delay: 120ms">
                    {!! st('about.story') !!}
                </div>
                <p class="mt-8 font-semibold">— {{ __('Lucas «Asylum» Bertone') }}</p>

                @if (st('about.collaborators'))
                    <div class="reveal mt-14 rounded-3xl border border-line p-8">
                        <h2 class="text-xl font-semibold">{{ st('about.collaborators_title', __('Artistas que suman a las obras')) }}</h2>
                        <p class="mt-3 text-lg text-ink-2">{{ st('about.collaborators') }}</p>
                    </div>
                @endif

                @if (st('seo.canonical'))
                    <p class="reveal mt-10 border-l-4 border-accent pl-5 text-muted">{{ st('seo.canonical') }}</p>
                @endif
            </div>
        </div>
    </section>

    @if ($press->isNotEmpty())
        <section class="border-t border-line py-20 sm:py-24">
            <div class="container-site">
                <h2 class="h-section reveal">{{ st('about.press_title', __('Prensa')) }}</h2>
                @include('site.partials.press-list', ['items' => $press])
            </div>
        </section>
    @endif

    @if ($clients->isNotEmpty())
        <section class="bg-paper-2/60 py-20 sm:py-24">
            <div class="container-site grid gap-12 lg:grid-cols-12">
                <h2 class="h-section reveal lg:col-span-4">{{ st('about.clients_title', __('Clientes e instituciones')) }}</h2>
                <div class="space-y-10 lg:col-span-8">
                    @foreach (['institution' => __('Instituciones'), 'brand' => __('Marcas'), 'social' => st('about.social_title', __('Proyectos de impacto social'))] as $kind => $label)
                        @if ($clients->has($kind))
                            <div class="reveal">
                                <h3 class="eyebrow text-ink">{{ $label }}</h3>
                                <ul class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($clients[$kind] as $client)
                                        <li class="rounded-full border border-line bg-paper px-4 py-2 text-sm font-medium">{{ $client->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.cta', ['title' => st('about.closing_title', __('Contanos qué querés lograr.'))])
@endsection
