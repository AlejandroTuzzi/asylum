{{-- 7 · Cifras --}}
@php($stats = setting('home.stats', []))
@if ($stats)
    <section id="stats" class="grain relative overflow-hidden bg-accent py-16 text-white sm:py-20">
        <div class="container-site grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-{{ min(4, count($stats)) }}">
            @foreach ($stats as $i => $stat)
                <div class="reveal min-w-0 border-l border-white/30 pl-4 sm:pl-8" style="--delay: {{ $i * 90 }}ms">
                    <p class="display text-[2.15rem] whitespace-nowrap sm:text-6xl lg:text-7xl">{{ $stat['value'] ?? '' }}</p>
                    <p class="mt-2 text-sm font-medium text-white/85 sm:text-base">{{ localized($stat['label'] ?? null) }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif
