{{-- 5 · Cómo trabajamos --}}
@php($steps = setting('process.steps', []))
<section id="process" class="py-20 sm:py-28">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <h2 class="h-section reveal">{{ st('home.process_title', __('No necesitás saber qué mural querés.')) }}</h2>
            <p class="lead reveal mt-6" style="--delay: 80ms">{{ st('home.process_text') }}</p>
            <a href="{{ lroute('process') }}" class="link-arrow reveal mt-8" style="--delay: 160ms">{{ st('home.process_link', __('Ver cómo trabajamos')) }} <x-ico name="arrow" class="size-4" /></a>
        </div>
        <ol class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
            @foreach ($steps as $i => $step)
                <li class="reveal relative rounded-3xl border border-line bg-white/50 p-7" style="--delay: {{ $i * 90 }}ms">
                    <span class="display text-6xl text-accent">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-lg font-semibold">{{ localized($step['title'] ?? null) }}</h3>
                </li>
            @endforeach
        </ol>
    </div>
</section>
