<ul class="mt-8 divide-y divide-line border-y border-line">
    @foreach ($items as $i => $item)
        <li class="reveal" style="--delay: {{ $i * 70 }}ms">
            <a @if ($item->url) href="{{ $item->url }}" target="_blank" rel="noopener" @endif
               class="group grid gap-2 py-7 sm:grid-cols-12 sm:items-center sm:gap-8">
                <span class="flex items-center gap-3 sm:col-span-3">
                    @if ($item->logo)
                        <img src="{{ media_url($item->logo) }}" alt="" class="h-6 w-auto grayscale" loading="lazy">
                    @endif
                    <span class="font-semibold">{{ $item->outlet }}</span>
                </span>
                <span class="display text-xl leading-snug sm:col-span-7 sm:text-2xl group-hover:text-accent transition-colors">{{ $item->tr('title') }}</span>
                <span class="flex items-center justify-between text-sm text-muted sm:col-span-2 sm:justify-end sm:gap-4">
                    {{ $item->published_on?->translatedFormat('M Y') }}
                    @if ($item->url)<x-ico name="arrow" class="size-4 -rotate-45 transition group-hover:rotate-0 group-hover:text-accent" />@endif
                </span>
            </a>
        </li>
    @endforeach
</ul>
