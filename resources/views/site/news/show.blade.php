@extends('site.layout')

@section('content')
    <article>
        <header class="pt-12 pb-10 sm:pt-16">
            <div class="container-site max-w-4xl">
                <a href="{{ lroute('news') }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-ink">
                    <x-ico name="arrow-left" class="size-4" /> {{ __('Novedades') }}
                </a>
                <p class="mt-8 text-xs font-semibold tracking-[0.14em] text-muted uppercase">
                    <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('d \d\e F \d\e Y') }}</time>
                    · {{ $article->readingMinutes() }} {{ __('min de lectura') }}
                </p>
                <h1 class="display reveal mt-4 text-4xl text-balance sm:text-5xl lg:text-6xl">{{ $article->tr('title') }}</h1>
                @if ($article->tr('excerpt'))
                    <p class="lead reveal mt-6" style="--delay: 80ms">{{ $article->tr('excerpt') }}</p>
                @endif
            </div>
        </header>

        @if ($article->cover_image)
            <div class="container-site max-w-6xl">
                <div class="relative aspect-[16/9] overflow-hidden rounded-[2rem] bg-paper-2">
                    <x-img :path="$article->cover_image" :alt="$article->tr('title')" eager sizes="(min-width: 1200px) 1150px, 100vw" class="absolute inset-0 size-full object-cover" />
                </div>
            </div>
        @endif

        <div class="container-site max-w-3xl py-14 sm:py-20">
            <div class="prose-site">
                {!! $article->tr('body') !!}
            </div>

            @if (! empty($article->hashtags))
                <ul class="mt-12 flex flex-wrap gap-2 border-t border-line pt-8">
                    @foreach ($article->hashtags as $hashtag)
                        <li><a href="{{ lroute('news', ['tag' => $hashtag]) }}" rel="tag" class="rounded-full bg-paper-2 px-3 py-1.5 text-sm font-medium text-ink-2 transition hover:bg-ink hover:text-paper">#{{ $hashtag }}</a></li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-10 flex items-center gap-4 rounded-3xl bg-white p-6">
                <x-img :path="setting('home.lucas_image') ?? setting('about.portrait')" :alt="__('Lucas «Asylum» Bertone')" sizes="56px" class="size-14 shrink-0 rounded-full object-cover" />
                <div>
                    <p class="font-semibold">{{ __('Lucas «Asylum» Bertone') }}</p>
                    <p class="text-sm text-muted">{{ __('Artista muralista, dirige Asylum Murales desde 2019.') }}</p>
                </div>
            </div>

            @if ($article->work)
                <a href="{{ $article->work->url() }}" class="link-arrow mt-8">{{ __('Ver la obra') }}: {{ $article->work->tr('title') }} <x-ico name="arrow" class="size-4" /></a>
            @endif
        </div>
    </article>

    @include('site.partials.cta', ['title' => st('home.closing_title', __('Contanos qué querés lograr.')), 'text' => st('home.closing_text')])

    @if ($more->isNotEmpty())
        <section class="py-20 sm:py-24">
            <div class="container-site">
                <h2 class="h-section reveal">{{ __('Seguí leyendo') }}</h2>
                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    @foreach ($more as $article)
                        @include('site.partials.article-card', ['article' => $article])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
