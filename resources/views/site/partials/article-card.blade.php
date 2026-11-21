<a href="{{ $article->url() }}" class="card-work reveal group block" style="--delay: {{ ($loop->index ?? 0) % 3 * 90 }}ms">
    <div class="relative aspect-[16/10] overflow-hidden rounded-3xl bg-paper-2">
        <x-img :path="$article->cover_image" :alt="$article->tr('title')" sizes="(min-width: 768px) 33vw, 100vw" class="absolute inset-0 size-full object-cover" />
    </div>
    <p class="mt-5 text-xs font-semibold tracking-[0.14em] text-muted uppercase">
        {{ $article->published_at?->translatedFormat('d M Y') }} · {{ $article->readingMinutes() }} {{ __('min de lectura') }}
    </p>
    <h3 class="display mt-2 text-xl leading-snug transition-colors group-hover:text-accent sm:text-2xl">{{ $article->tr('title') }}</h3>
    @if ($article->tr('excerpt'))
        <p class="mt-2 line-clamp-2 text-muted">{{ $article->tr('excerpt') }}</p>
    @endif
</a>
