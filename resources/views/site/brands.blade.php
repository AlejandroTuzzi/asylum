@extends('site.layout')

@section('content')
    @include('site.partials.page-header', [
        'eyebrow' => __('Murales para marcas'),
        'title' => st('brands.title', __('Murales para marcas y espacios.')),
        'intro' => st('brands.intro'),
    ])

    {{-- Los cuatro servicios --}}
    <section class="pb-12">
        <div class="container-site space-y-6">
            @foreach ($services as $i => $service)
                <article id="{{ $service->key }}" class="reveal scroll-mt-28 overflow-hidden rounded-[2rem] {{ $service->is_highlighted ? 'bg-white' : 'bg-paper-2/60' }}">
                    <div class="grid lg:grid-cols-2 {{ $i % 2 ? 'lg:[&>*:first-child]:order-2' : '' }}">
                        <div class="relative aspect-[4/3] lg:aspect-auto lg:min-h-[30rem] {{ $service->is_highlighted ? '' : 'lg:min-h-[22rem]' }}">
                            <x-img :path="$service->image" :alt="$service->tr('title')" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 size-full object-cover" />
                        </div>
                        <div class="flex flex-col justify-center p-8 sm:p-12 lg:p-14">
                            <span class="text-sm font-semibold text-accent">0{{ $i + 1 }}</span>
                            <h2 class="display mt-3 {{ $service->is_highlighted ? 'text-4xl sm:text-5xl' : 'text-3xl sm:text-4xl' }}">{{ $service->tr('title') }}</h2>
                            <p class="mt-5 text-lg leading-relaxed text-ink-2">{{ $service->tr('description') }}</p>

                            <dl class="mt-8 grid gap-4 border-t border-line pt-6 text-sm sm:grid-cols-3">
                                @if ($service->tr('ideal_for'))
                                    <div class="sm:col-span-3"><dt class="text-muted">{{ __('Ideal para') }}</dt><dd class="mt-1 font-medium">{{ $service->tr('ideal_for') }}</dd></div>
                                @endif
                                @if ($service->tr('size'))
                                    <div><dt class="text-muted">{{ __('Tamaño') }}</dt><dd class="mt-1 font-semibold">{{ $service->tr('size') }}</dd></div>
                                @endif
                                @if ($service->tr('duration'))
                                    <div><dt class="text-muted">{{ __('Tiempo promedio') }}</dt><dd class="mt-1 font-semibold">{{ $service->tr('duration') }}</dd></div>
                                @endif
                            </dl>

                            @if ($service->works->isNotEmpty())
                                <div class="mt-8 flex flex-wrap gap-3">
                                    @foreach ($service->works as $work)
                                        <a href="{{ $work->url() }}" class="link-arrow text-sm">{{ $work->tr('title') }} <x-ico name="arrow" class="size-4" /></a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Qué incluye siempre + materiales --}}
    <section class="py-20 sm:py-24">
        <div class="container-site grid gap-14 lg:grid-cols-2">
            <div>
                <h2 class="h-section reveal">{{ st('brands.includes_title', __('Qué incluye siempre')) }}</h2>
                <ul class="mt-10 space-y-4">
                    @foreach (setting('brands.includes', []) as $i => $item)
                        <li class="reveal flex gap-4 text-lg" style="--delay: {{ $i * 60 }}ms">
                            <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full bg-accent text-white"><x-ico name="check" class="size-4" stroke="2.4" /></span>
                            {{ localized($item['text'] ?? null) }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal self-start rounded-[2rem] bg-ink p-10 text-paper sm:p-12">
                <h2 class="display text-3xl">{{ st('brands.materials_title', __('Materiales y durabilidad')) }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-paper/80">{{ st('brands.materials') }}</p>
            </div>
        </div>
    </section>

    {{-- Por qué Asylum --}}
    @php($reasons = setting('brands.reasons', []))
    @if ($reasons)
        <section class="border-t border-line py-20 sm:py-28">
            <div class="container-site">
                <h2 class="h-section reveal max-w-2xl">{{ st('brands.reasons_title', __('Por qué Asylum')) }}</h2>
                <div class="mt-14 grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($reasons as $i => $r)
                        <div class="reveal" style="--delay: {{ $i % 3 * 80 }}ms">
                            <span class="grid size-12 place-items-center rounded-2xl bg-paper-2 text-accent"><x-ico :name="$r['icon'] ?? 'spark'" class="size-6" /></span>
                            <h3 class="mt-5 text-xl font-semibold">{{ localized($r['title'] ?? null) }}</h3>
                            <p class="mt-2 leading-relaxed text-muted">{{ localized($r['text'] ?? null) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Pago y contrato --}}
    @if (st('brands.payment'))
        <section class="pb-20 sm:pb-24">
            <div class="container-site">
                <div class="reveal flex flex-col gap-4 rounded-[2rem] border border-line p-8 sm:flex-row sm:items-center sm:gap-12 sm:p-12">
                    <h2 class="display shrink-0 text-2xl sm:text-3xl">{{ st('brands.payment_title', __('Pago y contrato')) }}</h2>
                    <p class="text-lg leading-relaxed text-ink-2">{{ st('brands.payment') }}</p>
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.cta', ['title' => st('brands.closing_title', __('Contanos qué querés lograr y armamos la propuesta.'))])
@endsection
