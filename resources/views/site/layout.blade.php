@php
    $locale = app()->getLocale();
    $alternates = $seo->resolvedAlternates();
    $socials = collect(['instagram', 'behance', 'linkedin', 'facebook', 'youtube', 'tiktok'])
        ->mapWithKeys(fn ($k) => [$k => setting("general.{$k}")])->filter();
    $organization = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        '@id' => url('/') . '#organization',
        'name' => 'Asylum Murales',
        'description' => st('seo.canonical'),
        'url' => url('/'),
        'logo' => setting('general.logo') ? url(media_url(setting('general.logo'))) : null,
        'image' => $seo->imageUrl(),
        'email' => setting('general.email'),
        'telephone' => setting('general.whatsapp'),
        'foundingDate' => '2019',
        'founder' => ['@type' => 'Person', 'name' => __('Lucas «Asylum» Bertone')],
        'areaServed' => array_values(array_filter([
            ...collect(setting('general.cities', []))->map(fn ($c) => ['@type' => 'City', 'name' => $c])->all(),
            ['@type' => 'State', 'name' => 'Córdoba, Argentina'],
            ['@type' => 'Country', 'name' => 'Argentina'],
            ['@type' => 'Country', 'name' => 'Brasil'],
        ])),
        'knowsAbout' => ['murales comerciales', 'murales de gran escala', 'photo points', 'murales 3D', 'murales decorativos', 'arte urbano para marcas'],
        'sameAs' => $socials->values()->all(),
    ]);
@endphp
<!DOCTYPE html>
<html lang="{{ \App\Support\Locales::hreflang($locale) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $seo->fullTitle() }}</title>
    @if ($seo->description)
        <meta name="description" content="{{ $seo->description }}">
    @endif
    <meta name="robots" content="{{ $seo->isIndexable() ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $seo->canonical ?? url()->current() }}">
    @foreach ($alternates as $altLocale => $altUrl)
        <link rel="alternate" hreflang="{{ \App\Support\Locales::hreflang($altLocale) }}" href="{{ $altUrl }}">
    @endforeach
    @isset($alternates['es'])
        <link rel="alternate" hreflang="x-default" href="{{ $alternates['es'] }}">
    @endisset

    <meta property="og:site_name" content="Asylum Murales">
    <meta property="og:type" content="{{ $seo->type }}">
    <meta property="og:title" content="{{ $seo->fullTitle() }}">
    @if ($seo->description)<meta property="og:description" content="{{ $seo->description }}">@endif
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ \App\Support\Locales::ALL[$locale]['og'] }}">
    @if ($seo->imageUrl())
        <meta property="og:image" content="{{ $seo->imageUrl() }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    @if (setting('seo.google_verification'))<meta name="google-site-verification" content="{{ setting('seo.google_verification') }}">@endif
    @if (setting('seo.bing_verification'))<meta name="msvalidate.01" content="{{ setting('seo.bing_verification') }}">@endif

    <meta name="theme-color" content="#141210">
    <link rel="icon" href="{{ media_url(setting('general.favicon')) ?? '/favicon.ico' }}">

    <script type="application/ld+json">{!! json_encode($organization, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @foreach ($seo->schema as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endforeach

    <script>
        window.AM = @js([
            'ga4' => setting('general.ga4_id'),
            'pixel' => setting('general.meta_pixel_id'),
            'consentRequired' => (bool) setting('general.cookie_banner', true),
        ]);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    {!! setting('general.head_scripts') !!}
</head>
<body class="min-h-dvh flex flex-col">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] btn btn-ink">{{ __('Saltar al contenido') }}</a>

    @include('site.partials.header', ['transparent' => $transparentHeader ?? false, 'alternates' => $alternates])

    <main id="contenido" class="flex-1">
        @yield('content')
    </main>

    @include('site.partials.footer', ['socials' => $socials])
    @include('site.partials.lightbox')
    @include('site.partials.consent')

    @if (setting('general.floating_whatsapp', true) && whatsapp_url())
        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" data-track="contact_whatsapp" data-track-location="floating"
           class="fixed right-4 bottom-4 z-40 grid size-14 place-items-center rounded-full bg-[#25d366] text-white shadow-[0_12px_30px_-8px_rgb(0_0_0/0.45)] transition hover:scale-105 md:hidden"
           aria-label="{{ __('Escribinos por WhatsApp') }}">
            <x-ico name="whatsapp" class="size-7" />
        </a>
    @endif
</body>
</html>
