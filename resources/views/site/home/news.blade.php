{{-- Novedades --}}
@if ($articles->isNotEmpty())
    <section id="news" class="border-t border-line py-20 sm:py-28">
        <div class="container-site">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="h-section reveal">{{ st('home.news_title', __('Novedades')) }}</h2>
                <a href="{{ lroute('news') }}" class="link-arrow reveal shrink-0">{{ __('Ver todas') }} <x-ico name="arrow" class="size-4" /></a>
            </div>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach ($articles as $article)
                    @include('site.partials.article-card', ['article' => $article])
                @endforeach
            </div>
        </div>
    </section>
@endif
