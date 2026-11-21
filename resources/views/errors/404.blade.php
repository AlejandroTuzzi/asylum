@php
    // La página de error no pasa por el middleware de idioma: se detecta por la URL.
    app()->setLocale(request()->is('pt', 'pt/*') ? 'pt' : 'es');
    $seo = app(\App\Support\Seo::class);
    $seo->title = st('legal.notfound_title', __('Esta pared todavía está en blanco.'));
    $seo->noindex = true;
    $seo->alternates([]);
@endphp
@extends('site.layout')

@section('content')
    <section class="grain relative overflow-hidden">
        <div class="container-site flex min-h-[70vh] flex-col items-start justify-center py-24">
            <p class="display text-[28vw] leading-none text-ink/[0.06] sm:text-[18rem]" aria-hidden="true">404</p>
            <h1 class="display -mt-10 max-w-3xl text-5xl text-balance sm:-mt-24 sm:text-7xl">{{ st('legal.notfound_title', __('Esta pared todavía está en blanco.')) }}</h1>
            @if (st('legal.notfound_text'))
                <p class="lead mt-6 max-w-xl">{{ st('legal.notfound_text') }}</p>
            @endif
            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ lroute('home') }}" class="btn btn-ink btn-lg">{{ __('Volver al inicio') }}</a>
                <a href="{{ lroute('works') }}" class="btn btn-ghost btn-lg">{{ __('Ver obras') }}</a>
            </div>
        </div>
    </section>
@endsection
