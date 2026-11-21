<a href="{{ $work->url() }}" class="card-work reveal group block" style="--delay: {{ ($loop->index ?? 0) % 3 * 90 }}ms">
    <div class="relative overflow-hidden rounded-3xl bg-paper-2 aspect-[4/3]">
        <x-img :path="$work->cover_image" :alt="$work->tr('title') . ($work->client ? ' – ' . $work->client : '')"
               sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw"
               class="absolute inset-0 size-full object-cover" />
        @if ($work->service)
            <span class="absolute top-4 left-4 rounded-full bg-paper/90 px-3 py-1 text-xs font-semibold backdrop-blur">{{ $work->service->tr('title') }}</span>
        @endif
        @if ($work->video_url)
            <span class="absolute top-4 right-4 grid size-9 place-items-center rounded-full bg-ink/70 text-paper backdrop-blur"><x-ico name="play" class="size-3.5" /></span>
        @endif
    </div>
    <div class="mt-5 flex items-start justify-between gap-4">
        <div>
            <h3 class="display text-xl sm:text-2xl">{{ $work->tr('title') }}</h3>
            <p class="mt-1 text-sm text-muted">{{ $work->metaLine() }}</p>
        </div>
        <span class="mt-1 grid size-10 shrink-0 place-items-center rounded-full border border-line transition duration-500 group-hover:border-accent group-hover:bg-accent group-hover:text-white">
            <x-ico name="arrow" class="size-4" />
        </span>
    </div>
</a>
