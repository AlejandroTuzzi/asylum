@php
    $hero = app(\App\Support\Settings::class)->group('hero');
    $mode = $hero['mode'] ?? 'image';
    $slides = collect($hero['slides'] ?? [])->filter(fn ($s) => filled($s['image'] ?? null))->values();
    $height = ['full' => 'min-h-[100svh]', 'large' => 'min-h-[80svh]', 'medium' => 'min-h-[65svh]'][$hero['height'] ?? 'full'] ?? 'min-h-[100svh]';
    $overlay = max(0, min(90, (int) ($hero['overlay'] ?? 45))) / 100;
    $showText = $hero['show_text'] ?? true;
    $center = ($hero['align'] ?? 'left') === 'center';
    $poster = $hero['video_poster'] ?? null;
    $mobile = $hero['mobile_image'] ?? $poster;
    $videoOnMobile = (bool) ($hero['video_on_mobile'] ?? false);
    $effect = $hero['slider_effect'] ?? 'zoom';
@endphp

<section class="relative isolate flex {{ $height }} items-end overflow-hidden bg-ink text-white" aria-label="{{ __('Portada') }}">
    {{-- Fondo --}}
    <div class="absolute inset-0 -z-10">
        @if (in_array($mode, ['video', 'youtube'], true))
            {{-- Foto (celular y mientras carga el video) --}}
            <x-img :path="$mobile" alt="" eager class="absolute inset-0 size-full object-cover {{ $videoOnMobile ? '' : 'md:hidden' }}" sizes="100vw" />
            <x-img :path="$poster ?? $mobile" alt="" eager class="absolute inset-0 hidden size-full object-cover md:block" sizes="100vw" />

            @if ($mode === 'video' && filled($hero['video_file'] ?? null))
                <video x-data="heroMedia({{ $videoOnMobile ? 'true' : 'false' }})" x-ref="video"
                       class="absolute inset-0 size-full object-cover opacity-0 transition-opacity duration-1000 {{ $videoOnMobile ? '' : 'hidden md:block' }}"
                       muted loop playsinline preload="none" aria-hidden="true"
                       @if ($poster) poster="{{ media_url($poster) }}" @endif>
                    <source data-src="{{ media_url($hero['video_file']) }}" type="{{ str_ends_with($hero['video_file'], '.webm') ? 'video/webm' : 'video/mp4' }}">
                </video>
            @elseif ($mode === 'youtube' && ($embed = \App\Support\Video::embedUrl($hero['youtube_url'] ?? null, background: true)))
                <div class="pointer-events-none absolute inset-0 {{ $videoOnMobile ? '' : 'hidden md:block' }}" aria-hidden="true">
                    <iframe src="{{ $embed }}" title="Video" allow="autoplay; encrypted-media" tabindex="-1" loading="lazy"
                            class="absolute top-1/2 left-1/2 h-[56.25vw] min-h-full w-[177.78vh] min-w-full -translate-x-1/2 -translate-y-1/2"></iframe>
                </div>
            @endif
        @elseif ($slides->count() > 1)
            <div x-data="slider({{ $slides->count() }}, {{ (int) ($hero['slider_interval'] ?? 6) }})" class="absolute inset-0">
                @foreach ($slides as $i => $slide)
                    <div class="absolute inset-0 transition-all duration-[1400ms] ease-out-soft"
                         :class="current === {{ $i }} ? 'opacity-100 z-10 {{ $effect === 'slide' ? 'translate-x-0' : '' }}' : 'opacity-0 z-0 {{ $effect === 'slide' ? 'translate-x-8' : '' }}'"
                         @if ($i > 0) style="opacity:0" @endif
                         x-bind:style="''">
                        <x-img :path="$slide['image']" :alt="localized($slide['alt'] ?? null) ?? ''" :eager="$i === 0" sizes="100vw"
                               class="size-full object-cover {{ $effect === 'zoom' ? 'motion-safe:animate-[kenburns_14s_ease-out_both]' : '' }}" />
                    </div>
                @endforeach
                <div class="absolute right-5 bottom-6 z-20 flex gap-2 sm:right-8 lg:right-12">
                    @foreach ($slides as $i => $slide)
                        <button type="button" x-on:click="go({{ $i }})" class="h-1 rounded-full bg-white transition-all duration-500"
                                :class="current === {{ $i }} ? 'w-10 opacity-100' : 'w-4 opacity-40'" aria-label="{{ __('Imagen') }} {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            </div>
        @else
            <x-img :path="$slides->first()['image'] ?? $mobile" :alt="localized($slides->first()['alt'] ?? null) ?? ''" eager sizes="100vw" class="absolute inset-0 size-full object-cover" />
        @endif

        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgb(0 0 0 / {{ $overlay * 0.55 }}) 0%, rgb(0 0 0 / {{ $overlay * 0.35 }}) 40%, rgb(0 0 0 / {{ min(0.92, $overlay * 1.6) }}) 100%)"></div>
    </div>

    {{-- Texto --}}
    @if ($showText)
        <div class="container-site relative z-20 pt-32 pb-16 sm:pb-20 lg:pb-24 {{ $center ? 'text-center' : '' }}">
            <div class="{{ $center ? 'mx-auto max-w-5xl' : 'max-w-5xl' }}">
                @if (filled(localized($hero['eyebrow'] ?? null)))
                    <p class="eyebrow reveal text-white/90">{{ localized($hero['eyebrow']) }}</p>
                @endif
                <h1 class="display reveal mt-5 text-[2.6rem] text-balance sm:text-6xl lg:text-[5.6rem]" style="--delay: 80ms">
                    {{ localized($hero['title'] ?? null) ?? __('Murales que hacen que tus clientes recuerden tu marca.') }}
                </h1>
                @if (filled(localized($hero['subtitle'] ?? null)))
                    <p class="reveal mt-6 max-w-2xl text-lg leading-relaxed text-white/85 sm:text-xl {{ $center ? 'mx-auto' : '' }}" style="--delay: 160ms">
                        {{ localized($hero['subtitle']) }}
                    </p>
                @endif
                @if ($hero['show_buttons'] ?? true)
                    <div class="reveal mt-9 flex flex-wrap gap-3 {{ $center ? 'justify-center' : '' }}" style="--delay: 240ms">
                        <a href="{{ lroute('meeting') }}" class="btn btn-accent btn-lg" data-track="cta_meeting" data-track-location="hero">
                            <x-ico name="calendar" /> {{ localized($hero['primary_label'] ?? null) ?? __('Agendá tu reunión estratégica') }}
                        </a>
                        <a href="{{ lroute('works') }}" class="btn btn-ghost btn-lg text-white">
                            {{ localized($hero['secondary_label'] ?? null) ?? __('Ver obras') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <h1 class="sr-only">{{ localized($hero['title'] ?? null) ?? 'Asylum Murales' }}</h1>
    @endif

    <a href="#{{ $sections->first() ?? 'contenido' }}" class="absolute bottom-6 left-1/2 z-20 hidden h-12 w-px -translate-x-1/2 overflow-hidden bg-white/25 lg:block" aria-label="{{ __('Bajar') }}">
        <span class="absolute inset-x-0 top-0 h-1/2 bg-white motion-safe:animate-[scroll-cue_1.8s_ease-in-out_infinite]"></span>
    </a>
</section>
