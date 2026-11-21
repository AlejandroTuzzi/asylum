@php
    $nav = [
        ['works', __('Obras')],
        ['brands', __('Murales para marcas')],
        ['process', __('Cómo trabajamos')],
        ['about', __('Sobre Asylum')],
    ];
    $current = \Illuminate\Support\Str::after((string) request()->route()?->getName(), '.');
    $logo = setting('general.logo');
    $logoLight = setting('general.logo_light') ?: $logo;
@endphp
<header x-data="siteHeader"
        @class(['fixed inset-x-0 top-0 z-50 transition-[background,color,box-shadow,padding] duration-500'])
        :class="scrolled || open || {{ $transparent ? 'false' : 'true' }}
            ? 'bg-paper/90 text-ink backdrop-blur-xl shadow-[0_1px_0_rgb(20_18_16/0.08)]'
            : 'bg-transparent text-white'">
    <div class="container-site flex h-[72px] items-center justify-between gap-6 lg:h-20">
        <a href="{{ lroute('home') }}" class="relative z-10 flex items-center gap-2" aria-label="Asylum Murales – {{ __('Inicio') }}">
            @if ($logo)
                <img src="{{ media_url($logo) }}" alt="Asylum Murales" class="h-8 w-auto lg:h-9" :class="scrolled || open || {{ $transparent ? 'false' : 'true' }} ? '' : 'hidden'">
                <img src="{{ media_url($logoLight) }}" alt="" aria-hidden="true" class="h-8 w-auto lg:h-9" :class="scrolled || open || {{ $transparent ? 'false' : 'true' }} ? 'hidden' : ''" x-cloak>
            @else
                <span class="display text-[1.35rem] tracking-[0.06em] lg:text-2xl">ASYLUM</span>
                <span class="text-sm font-medium opacity-70">murales</span>
                <span class="size-1.5 rounded-full bg-accent"></span>
            @endif
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="{{ __('Menú principal') }}">
            @foreach ($nav as [$key, $label])
                <a href="{{ lroute($key) }}"
                   @class(['relative text-[0.94rem] font-medium transition-opacity hover:opacity-100',
                           'opacity-100 after:absolute after:inset-x-0 after:-bottom-1.5 after:h-0.5 after:rounded-full after:bg-accent' => str_starts_with($current, $key),
                           'opacity-75' => ! str_starts_with($current, $key)])>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <div class="hidden items-center text-xs font-semibold tracking-wider sm:flex" aria-label="{{ __('Idioma') }}">
                @foreach (\App\Support\Locales::ALL as $code => $lang)
                    @if (isset($alternates[$code]))
                        <a href="{{ $alternates[$code] }}" hreflang="{{ $lang['hreflang'] }}" lang="{{ $lang['hreflang'] }}"
                           @class(['px-1.5 py-1 transition', 'opacity-100' => $code === app()->getLocale(), 'opacity-50 hover:opacity-100' => $code !== app()->getLocale()])>{{ $lang['label'] }}</a>
                        @if (! $loop->last)<span class="opacity-30">·</span>@endif
                    @endif
                @endforeach
            </div>

            <a href="{{ lroute('meeting') }}" class="btn btn-accent hidden !py-2.5 sm:inline-flex" data-track="cta_meeting" data-track-location="header">
                <x-ico name="calendar" class="size-4" />
                {{ __('Agendá tu reunión') }}
            </a>

            <button type="button" class="relative z-10 grid size-11 place-items-center rounded-full lg:hidden" x-on:click="open = !open"
                    :aria-expanded="open" aria-controls="menu-movil" aria-label="{{ __('Menú') }}">
                <x-ico name="menu" class="size-6" x-show="!open" />
                <x-ico name="close" class="size-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    {{-- Menú celular --}}
    <div id="menu-movil" x-show="open" x-cloak
         x-transition:enter="transition duration-500 ease-out-soft" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-x-0 top-[72px] bottom-0 overflow-y-auto bg-paper text-ink lg:hidden"
         x-on:keydown.escape.window="open = false">
        <nav class="container-site flex flex-col gap-1 pt-6 pb-10">
            @foreach ($nav as [$key, $label])
                <a href="{{ lroute($key) }}" class="display border-b border-line py-4 text-3xl" x-on:click="open = false">{{ $label }}</a>
            @endforeach
            <a href="{{ lroute('news') }}" class="py-3 text-lg text-muted">{{ __('Novedades') }}</a>
            <a href="{{ lroute('faq') }}" class="py-3 text-lg text-muted">{{ __('Preguntas frecuentes') }}</a>

            <a href="{{ lroute('meeting') }}" class="btn btn-accent btn-lg mt-6" data-track="cta_meeting" data-track-location="menu">
                <x-ico name="calendar" /> {{ __('Agendá tu reunión estratégica') }}
            </a>

            <div class="mt-6 flex gap-4 text-sm font-semibold">
                @foreach (\App\Support\Locales::ALL as $code => $lang)
                    @isset($alternates[$code])
                        <a href="{{ $alternates[$code] }}" @class(['underline underline-offset-4 decoration-accent decoration-2' => $code === app()->getLocale(), 'opacity-60' => $code !== app()->getLocale()])>{{ $lang['name'] }}</a>
                    @endisset
                @endforeach
            </div>
        </nav>
    </div>
</header>
@unless ($transparent)
    <div class="h-[72px] lg:h-20" aria-hidden="true"></div>
@endunless
