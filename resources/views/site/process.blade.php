@extends('site.layout')

@section('content')
    @include('site.partials.page-header', [
        'eyebrow' => __('Cómo trabajamos'),
        'title' => st('process.title', __('No necesitás saber qué mural querés.')),
        'intro' => st('process.intro'),
    ])

    <section class="pb-20">
        <div class="container-site">
            <ol class="relative space-y-6">
                @foreach (setting('process.steps', []) as $i => $step)
                    <li class="reveal grid overflow-hidden rounded-[2rem] bg-white lg:grid-cols-12">
                        <div class="flex flex-col p-8 sm:p-12 lg:col-span-7">
                            <div class="flex items-baseline gap-5">
                                <span class="display text-7xl text-accent sm:text-8xl">0{{ $i + 1 }}</span>
                                <h2 class="display text-3xl sm:text-4xl">{{ localized($step['title'] ?? null) }}</h2>
                            </div>
                            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-ink-2">{{ localized($step['text'] ?? null) }}</p>
                            @if ($i === 0 && st('process.note'))
                                <p class="mt-6 max-w-xl rounded-2xl bg-paper px-5 py-4 text-sm text-muted">{{ st('process.note') }}</p>
                            @endif
                        </div>
                        <div class="relative min-h-64 lg:col-span-5">
                            <x-img :path="$step['image'] ?? null" :alt="localized($step['title'] ?? null) ?? ''" sizes="(min-width: 1024px) 40vw, 100vw" class="absolute inset-0 size-full object-cover" />
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="pb-20 sm:pb-28">
        <div class="container-site grid gap-6 lg:grid-cols-2">
            @if ($times = setting('process.times', []))
                <div class="reveal rounded-[2rem] bg-ink p-10 text-paper sm:p-12">
                    <h2 class="display text-3xl">{{ st('process.times_title', __('Tiempos típicos')) }}</h2>
                    <dl class="mt-8 divide-y divide-paper/15">
                        @foreach ($times as $row)
                            <div class="flex items-baseline justify-between gap-6 py-4">
                                <dt class="text-paper/75">{{ localized($row['label'] ?? null) }}</dt>
                                <dd class="display text-2xl text-accent">{{ localized($row['value'] ?? null) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif
            @if (st('process.payment'))
                <div class="reveal rounded-[2rem] border border-line p-10 sm:p-12" style="--delay: 80ms">
                    <h2 class="display text-3xl">{{ st('process.payment_title', __('Pago y contrato')) }}</h2>
                    <p class="mt-6 text-lg leading-relaxed text-ink-2">{{ st('process.payment') }}</p>
                </div>
            @endif
        </div>
    </section>

    @include('site.partials.cta', ['title' => st('process.closing_title', __('¿Listo para empezar?'))])
@endsection
