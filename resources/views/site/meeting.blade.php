@extends('site.layout')

@php
    $calendly = setting('general.calendly_url');
    if ($calendly) {
        $query = array_filter([
            'hide_gdpr_banner' => 1,
            'hide_event_type_details' => setting('general.calendly_hide_details') ? 1 : null,
            'primary_color' => setting('general.calendly_color') ?: 'e8452c',
            'locale' => app()->getLocale(),
        ]);
        $calendly .= (str_contains($calendly, '?') ? '&' : '?') . http_build_query($query);
    }
    $options = fn (string $key) => collect(setting("form.{$key}", []))->map(fn ($o) => localized($o['label'] ?? null))->filter()->values();
    $sent = session('lead_sent');
@endphp

@section('content')
    <section class="pt-12 pb-16 sm:pt-16">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="eyebrow reveal text-ink">{{ __('Reunión estratégica') }}</p>
                <h1 class="display reveal mt-4 text-5xl text-balance sm:text-6xl lg:text-7xl" style="--delay: 60ms">{{ st('meeting.title', __('Agendá tu reunión estratégica.')) }}</h1>
                <p class="lead reveal mt-6 max-w-2xl" style="--delay: 120ms">{{ st('meeting.intro') }}</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                @if ($happens = setting('meeting.happens', []))
                    <div class="reveal rounded-3xl bg-white p-7">
                        <h2 class="font-semibold">{{ st('meeting.happens_title', __('Qué pasa en la reunión')) }}</h2>
                        <ul class="mt-4 space-y-3 text-ink-2">
                            @foreach ($happens as $item)
                                <li class="flex gap-3"><x-ico name="check" class="mt-0.5 size-5 text-accent" stroke="2.2" /> {{ localized($item['text'] ?? null) }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($bring = setting('meeting.bring', []))
                    <div class="reveal rounded-3xl border border-line p-7" style="--delay: 80ms">
                        <h2 class="font-semibold">{{ st('meeting.bring_title', __('Qué conviene tener a mano')) }}</h2>
                        <ul class="mt-4 space-y-3 text-ink-2">
                            @foreach ($bring as $item)
                                <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 rounded-full bg-accent"></span> {{ localized($item['text'] ?? null) }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Calendly --}}
    @if ($calendly)
        <section id="agenda" class="pb-16">
            <div class="container-site">
                <div class="overflow-hidden rounded-[2rem] bg-white">
                    <div class="flex flex-col gap-2 border-b border-line p-7 sm:flex-row sm:items-end sm:justify-between sm:p-10">
                        <h2 class="display text-3xl sm:text-4xl">{{ st('meeting.calendar_title', __('Elegí día y horario')) }}</h2>
                        <p class="text-sm text-muted">{{ __('60 minutos · presencial en Córdoba o por videollamada') }}</p>
                    </div>
                    <div x-data="calendly(@js($calendly))" class="relative min-h-[700px]">
                        <div x-ref="widget" class="h-[700px] w-full"></div>
                        <div x-show="!loaded" class="absolute inset-0 grid place-items-center text-muted">
                            <span class="flex items-center gap-3"><span class="size-5 animate-spin rounded-full border-2 border-line border-t-accent"></span> {{ __('Cargando calendario…') }}</span>
                        </div>
                        <noscript><p class="p-10 text-center"><a class="link-arrow" href="{{ $calendly }}">{{ __('Abrir el calendario') }}</a></p></noscript>
                    </div>
                    @if (st('meeting.calendar_note'))
                        <p class="border-t border-line px-7 py-5 text-sm text-muted sm:px-10">{{ st('meeting.calendar_note') }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Formulario + WhatsApp --}}
    <section id="formulario" class="scroll-mt-24 pb-24">
        <div class="container-site grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <h2 class="h-section reveal">{{ st('meeting.form_title', __('Contanos tu proyecto')) }}</h2>
                <p class="lead reveal mt-5">{{ st('meeting.form_intro') }}</p>
                @if (whatsapp_url())
                    <div class="reveal mt-10 rounded-3xl bg-[#25d366]/10 p-7">
                        <p class="font-semibold">{{ st('meeting.whatsapp_title', __('¿Preferís escribirnos?')) }}</p>
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn mt-4 bg-[#25d366] text-white hover:brightness-95" data-track="contact_whatsapp" data-track-location="meeting">
                            <x-ico name="whatsapp" /> {{ __('Escribinos por WhatsApp') }}
                        </a>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-8">
                @if ($sent !== null)
                    <div class="rounded-[2rem] bg-ink p-10 text-paper sm:p-14" x-data x-init="window.amTrack?.('generate_lead', { form: 'contanos_tu_proyecto' })" role="status">
                        <span class="grid size-14 place-items-center rounded-full bg-accent"><x-ico name="check" class="size-7" stroke="2.4" /></span>
                        <p class="display mt-6 text-3xl sm:text-4xl">
                            {{ str_replace(':name', e($sent), st('meeting.confirmation', __('Gracias, :name. Recibimos tu consulta y te respondemos en horario de 8 a 18 h.'))) }}
                        </p>
                        @if ($calendly)
                            <a href="#agenda" class="link-arrow mt-8 text-paper">{{ __('Mientras tanto, podés elegir día y horario para la reunión') }} <x-ico name="arrow" class="size-4" /></a>
                        @endif
                    </div>
                @else
                    <form method="POST" action="{{ lroute('leads.store') }}" x-data="leadForm" x-on:submit="submit()"
                          class="reveal grid gap-5 rounded-[2rem] bg-white p-7 sm:grid-cols-2 sm:p-10" novalidate>
                        @csrf
                        <input type="hidden" name="_started" value="{{ $formStartedAt }}">
                        <input type="hidden" name="landing_page" value="">
                        @foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'] as $utm)
                            <input type="hidden" name="{{ $utm }}" value="">
                        @endforeach
                        {{-- Trampa para bots: invisible para personas --}}
                        <div class="absolute -left-[9999px]" aria-hidden="true">
                            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        @if ($errors->any())
                            <div class="rounded-2xl bg-accent/10 p-4 text-sm text-accent-dark sm:col-span-2" role="alert">
                                {{ __('Revisá los campos marcados.') }}
                            </div>
                        @endif

                        @foreach ([
                            ['name', __('Nombre'), 'text', true, 'autocomplete="name"'],
                            ['company', __('Empresa'), 'text', false, 'autocomplete="organization"'],
                            ['email', __('Email'), 'email', true, 'autocomplete="email" inputmode="email"'],
                            ['whatsapp', __('WhatsApp'), 'tel', false, 'autocomplete="tel" inputmode="tel"'],
                            ['city', __('Ciudad y país'), 'text', false, 'autocomplete="address-level2"'],
                            ['measurements', __('Medidas aproximadas (alto y ancho)'), 'text', false, 'placeholder="' . e(__('Ej: 3 m × 8 m')) . '"'],
                        ] as [$name, $label, $type, $required, $attrs])
                            <div class="field">
                                <label for="f-{{ $name }}">{{ $label }} @if ($required)<span class="text-accent">*</span>@endif</label>
                                <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @if ($required) required @endif {!! $attrs !!}
                                       @class(['input', 'input-error' => $errors->has($name)])>
                                @error($name)<p class="text-sm text-accent-dark">{{ $message }}</p>@enderror
                            </div>
                        @endforeach

                        @if (($spaces = $options('space_types'))->isNotEmpty())
                            <div class="field">
                                <label for="f-space_type">{{ __('Tipo de espacio') }}</label>
                                <select id="f-space_type" name="space_type" class="input">
                                    <option value="">{{ __('Elegí una opción') }}</option>
                                    @foreach ($spaces as $opt)<option @selected(old('space_type') === $opt)>{{ $opt }}</option>@endforeach
                                </select>
                            </div>
                        @endif

                        <div class="field">
                            <label for="f-photos_link">{{ __('Enlace a fotos del lugar') }}</label>
                            <input id="f-photos_link" name="photos_link" type="url" value="{{ old('photos_link') }}" placeholder="https://drive.google.com/…" @class(['input', 'input-error' => $errors->has('photos_link')])>
                            @error('photos_link')<p class="text-sm text-accent-dark">{{ $message }}</p>@enderror
                        </div>

                        <div class="field sm:col-span-2">
                            <label for="f-goal">{{ __('¿Qué querés lograr?') }}</label>
                            <textarea id="f-goal" name="goal" rows="4" class="input" placeholder="{{ __('Contanos de tu marca, tu espacio y tu objetivo.') }}">{{ old('goal') }}</textarea>
                        </div>

                        @if (setting('form.show_budget', true) && ($budgets = $options('budget_ranges'))->isNotEmpty())
                            <div class="field">
                                <label for="f-budget_range">{{ __('Rango de presupuesto') }}</label>
                                <select id="f-budget_range" name="budget_range" class="input">
                                    <option value="">{{ __('Elegí una opción') }}</option>
                                    @foreach ($budgets as $opt)<option @selected(old('budget_range') === $opt)>{{ $opt }}</option>@endforeach
                                </select>
                            </div>
                        @endif

                        @if (($deadlines = $options('deadlines'))->isNotEmpty())
                            <div class="field">
                                <label for="f-deadline">{{ __('Plazo deseado') }}</label>
                                <select id="f-deadline" name="deadline" class="input">
                                    <option value="">{{ __('Elegí una opción') }}</option>
                                    @foreach ($deadlines as $opt)<option @selected(old('deadline') === $opt)>{{ $opt }}</option>@endforeach
                                </select>
                            </div>
                        @endif

                        @if (($sources = $options('sources'))->isNotEmpty())
                            <div class="field">
                                <label for="f-source">{{ __('¿Cómo nos conociste?') }}</label>
                                <select id="f-source" name="source" class="input">
                                    <option value="">{{ __('Elegí una opción') }}</option>
                                    @foreach ($sources as $opt)<option @selected(old('source') === $opt)>{{ $opt }}</option>@endforeach
                                </select>
                            </div>
                        @endif

                        <label class="flex items-start gap-3 text-sm text-ink-2 sm:col-span-2">
                            <input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 size-5 shrink-0 rounded accent-[#e8452c]">
                            <span>{{ __('Acepto el uso de mis datos para recibir una respuesta.') }} <a href="{{ lroute('privacy') }}" class="underline">{{ __('Privacidad') }}</a></span>
                        </label>
                        @error('consent')<p class="text-sm text-accent-dark sm:col-span-2">{{ $message }}</p>@enderror

                        <div class="flex flex-wrap items-center gap-4 sm:col-span-2">
                            <button type="submit" class="btn btn-accent btn-lg" :disabled="sending" :class="sending && 'opacity-70'">
                                <span x-show="!sending">{{ __('Enviar consulta') }}</span>
                                <span x-show="sending" x-cloak>{{ __('Enviando…') }}</span>
                                <x-ico name="arrow" />
                            </button>
                            <p class="text-sm text-muted">{{ __('Te respondemos en horario de :hours.', ['hours' => st('general.hours', '8 a 18 h')]) }}</p>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
