@extends('site.layout')

@section('content')
    @include('site.partials.page-header', [
        'eyebrow' => __('Preguntas frecuentes'),
        'title' => __('Preguntas frecuentes'),
    ])

    <section class="pb-24">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8" x-data="{ open: 0 }">
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($faqs as $i => $faq)
                        <li class="reveal">
                            <h2>
                                <button type="button" class="flex w-full items-center justify-between gap-6 py-6 text-left text-lg font-semibold sm:text-xl"
                                        x-on:click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}" aria-controls="faq-{{ $i }}">
                                    {{ $faq->tr('question') }}
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full border border-line transition duration-300"
                                          :class="open === {{ $i }} ? 'rotate-45 bg-accent border-accent text-white' : ''">
                                        <x-ico name="plus" class="size-4" />
                                    </span>
                                </button>
                            </h2>
                            <div id="faq-{{ $i }}" x-show="open === {{ $i }}" x-collapse.duration.400ms @if ($i !== 0) x-cloak @endif>
                                <p class="max-w-3xl pb-7 text-lg leading-relaxed text-ink-2">{{ $faq->tr('answer') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <aside class="lg:col-span-4">
                <div class="reveal sticky top-28 rounded-[2rem] bg-ink p-8 text-paper">
                    <h2 class="display text-2xl">{{ __('¿Tenés otra pregunta?') }}</h2>
                    <p class="mt-3 text-paper/75">{{ __('Agendá tu reunión estratégica: una hora para entender tu marca y tu objetivo.') }}</p>
                    <a href="{{ lroute('meeting') }}" class="btn btn-accent mt-6 w-full" data-track="cta_meeting" data-track-location="faq">{{ __('Agendá tu reunión') }}</a>
                    @if (whatsapp_url())
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn btn-ghost mt-3 w-full" data-track="contact_whatsapp" data-track-location="faq"><x-ico name="whatsapp" /> WhatsApp</a>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection
