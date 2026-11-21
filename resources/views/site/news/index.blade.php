@extends('site.layout')

@section('content')
    @include('site.partials.page-header', [
        'eyebrow' => __('Novedades'),
        'title' => $tag ? '#' . $tag : __('Novedades'),
        'intro' => $tag ? null : __('Lo que estamos pintando, cómo lo hacemos y lo que aprendimos en cada obra.'),
    ])

    <section class="pb-24">
        <div class="container-site">
            @if ($tag)
                <a href="{{ lroute('news') }}" class="mb-10 inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-ink"><x-ico name="arrow-left" class="size-4" /> {{ __('Todas las novedades') }}</a>
            @endif

            @if ($articles->isEmpty())
                <p class="py-20 text-center text-lg text-muted">{{ __('Todavía no hay novedades publicadas.') }}</p>
            @else
                <div class="grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        @include('site.partials.article-card', ['article' => $article])
                    @endforeach
                </div>
                <div class="mt-16">{{ $articles->links() }}</div>
            @endif
        </div>
    </section>

    @include('site.partials.cta', ['title' => st('home.closing_title', __('Contanos qué querés lograr.'))])
@endsection
