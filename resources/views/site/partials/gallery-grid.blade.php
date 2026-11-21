{{-- Grilla tipo mosaico: respeta fotos/videos horizontales y verticales --}}
@php
    $lbItems = $items->map(fn ($item) => $item->isVideo()
        ? ['type' => 'video', 'embed' => \App\Support\Video::embedUrl($item->video_url, autoplay: true), 'vertical' => $item->isVertical(), 'caption' => $item->tr('caption') ?: $item->tr('title')]
        : ['type' => 'image', 'src' => media_url($item->image), 'alt' => $item->tr('caption') ?: $item->tr('title'), 'caption' => $item->tr('caption') ?: $item->tr('title')]
    )->values();
@endphp
<div class="columns-1 gap-4 sm:columns-2 lg:columns-3 [&>*]:mb-4" x-data>
    @foreach ($items as $i => $item)
        <figure class="reveal break-inside-avoid" style="--delay: {{ $i % 3 * 70 }}ms" {!! isset($filterable) ? 'x-show="visible(' . e(json_encode(trim(($item->service?->key ?? $item->work?->service?->key ?? '') . ' ' . $item->type . ' ' . $item->orientation))) . ')"' : '' !!}>
            <button type="button" x-on:click="$store.lightbox.show(@js($lbItems), {{ $i }})"
                    class="group relative block w-full overflow-hidden rounded-3xl bg-paper-2 {{ $item->isVertical() ? 'aspect-[9/16] sm:aspect-[3/4]' : 'aspect-[4/3]' }}"
                    aria-label="{{ $item->isVideo() ? __('Ver video') : __('Ampliar foto') }}">
                @if ($item->image)
                    <x-img :path="$item->image" :alt="$item->tr('caption') ?: ($item->tr('title') ?: 'Asylum Murales')" sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw"
                           class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105" />
                @elseif ($thumb = $item->thumbnailUrl())
                    <img src="{{ $thumb }}" alt="{{ $item->tr('title') }}" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105">
                @endif
                @if ($item->isVideo())
                    <span class="absolute inset-0 grid place-items-center bg-ink/20 transition group-hover:bg-ink/35">
                        <span class="grid size-16 place-items-center rounded-full bg-paper/95 text-ink shadow-xl transition duration-500 group-hover:scale-110 group-hover:bg-accent group-hover:text-white">
                            <x-ico name="play" class="ml-0.5 size-5" />
                        </span>
                    </span>
                @endif
            </button>
            @if ($item->tr('title'))
                <figcaption class="mt-2.5 text-sm font-medium">{{ $item->tr('title') }}
                    @if ($item->work)<span class="text-muted"> · {{ $item->work->client }}</span>@endif
                </figcaption>
            @endif
        </figure>
    @endforeach
</div>
