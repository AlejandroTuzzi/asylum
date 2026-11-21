{{-- 9 · Prensa --}}
@if ($press->isNotEmpty())
    <section id="press" class="border-y border-line bg-paper-2/50 py-20 sm:py-24">
        <div class="container-site">
            <h2 class="eyebrow reveal text-ink">{{ st('home.press_title', __('Hablaron de nosotros')) }}</h2>
            @include('site.partials.press-list', ['items' => $press])
        </div>
    </section>
@endif
