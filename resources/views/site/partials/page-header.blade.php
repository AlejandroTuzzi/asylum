<section class="pt-14 pb-12 sm:pt-20 sm:pb-16">
    <div class="container-site">
        @isset($eyebrow)
            <p class="eyebrow reveal text-ink">{{ $eyebrow }}</p>
        @endisset
        <h1 class="display reveal mt-4 max-w-5xl text-5xl text-balance sm:text-6xl lg:text-[5.25rem]" style="--delay: 60ms">{{ $title }}</h1>
        @if (! empty($intro))
            <p class="lead reveal mt-6 max-w-3xl" style="--delay: 120ms">{{ $intro }}</p>
        @endif
        {{ $slot ?? '' }}
    </div>
</section>
