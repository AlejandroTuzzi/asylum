@php($logoLight = setting('general.logo_light'))
<footer class="relative overflow-hidden bg-ink text-paper">
    <div class="container-site grid gap-12 py-16 lg:grid-cols-12 lg:py-24">
        <div class="lg:col-span-5">
            <a href="{{ lroute('home') }}" class="inline-flex items-center gap-2" aria-label="Asylum Murales">
                @if ($logoLight)
                    <img src="{{ media_url($logoLight) }}" alt="Asylum Murales" class="h-10 w-auto" loading="lazy">
                @else
                    <span class="display text-3xl tracking-[0.06em]">ASYLUM</span>
                    <span class="font-medium opacity-60">murales</span>
                    <span class="size-2 rounded-full bg-accent"></span>
                @endif
            </a>
            <p class="mt-5 max-w-sm text-paper/70">{{ st('general.tagline', __('Estudio de murales. Córdoba, Argentina y Brasil.')) }}</p>
            <a href="{{ lroute('meeting') }}" class="btn btn-accent mt-8" data-track="cta_meeting" data-track-location="footer">
                <x-ico name="calendar" class="size-4" /> {{ __('Agendá tu reunión estratégica') }}
            </a>
        </div>

        <div class="grid gap-10 sm:grid-cols-3 lg:col-span-7">
            <div>
                <h2 class="text-xs font-semibold tracking-[0.16em] text-paper/50 uppercase">{{ __('Sitio') }}</h2>
                <ul class="mt-4 space-y-2.5">
                    <li><a class="hover:text-accent" href="{{ lroute('works') }}">{{ __('Obras') }}</a></li>
                    <li><a class="hover:text-accent" href="{{ lroute('brands') }}">{{ __('Murales para marcas') }}</a></li>
                    <li><a class="hover:text-accent" href="{{ lroute('process') }}">{{ __('Cómo trabajamos') }}</a></li>
                    <li><a class="hover:text-accent" href="{{ lroute('about') }}">{{ __('Sobre Asylum') }}</a></li>
                    <li><a class="hover:text-accent" href="{{ lroute('gallery') }}">{{ __('Galería') }}</a></li>
                </ul>
            </div>
            <div>
                <h2 class="text-xs font-semibold tracking-[0.16em] text-paper/50 uppercase">{{ __('Más') }}</h2>
                <ul class="mt-4 space-y-2.5">
                    <li><a class="hover:text-accent" href="{{ lroute('faq') }}">{{ __('Preguntas frecuentes') }}</a></li>
                    <li><a class="hover:text-accent" href="{{ lroute('news') }}">{{ __('Novedades') }}</a></li>
                    <li><a class="hover:text-accent" href="{{ lroute('privacy') }}">{{ __('Privacidad') }}</a></li>
                </ul>
            </div>
            <div>
                <h2 class="text-xs font-semibold tracking-[0.16em] text-paper/50 uppercase">{{ __('Contacto') }}</h2>
                <ul class="mt-4 space-y-2.5 text-paper/85">
                    @if (whatsapp_url())
                        <li><a class="inline-flex items-center gap-2 hover:text-accent" href="{{ whatsapp_url() }}" target="_blank" rel="noopener" data-track="contact_whatsapp" data-track-location="footer"><x-ico name="whatsapp" class="size-4" /> {{ setting('general.whatsapp') }}</a></li>
                    @endif
                    @if (setting('general.email'))
                        <li><a class="inline-flex items-center gap-2 hover:text-accent" href="mailto:{{ setting('general.email') }}"><x-ico name="mail" class="size-4" /> {{ setting('general.email') }}</a></li>
                    @endif
                    @if (st('general.hours'))
                        <li class="inline-flex items-center gap-2"><x-ico name="clock" class="size-4" /> {{ __('Horario') }}: {{ st('general.hours') }}</li>
                    @endif
                </ul>
                @if ($socials->isNotEmpty())
                    <div class="mt-5 flex gap-2">
                        @foreach ($socials as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener me" class="grid size-10 place-items-center rounded-full border border-paper/20 transition hover:border-accent hover:text-accent" aria-label="{{ ucfirst($network) }}">
                                <x-ico :name="$network" class="size-[1.1rem]" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="container-site flex flex-col gap-3 border-t border-paper/10 py-6 text-sm text-paper/50 sm:flex-row sm:items-center sm:justify-between">
        <p>© {{ date('Y') }} {{ __('Asylum Murales') }} · {{ __('Lucas «Asylum» Bertone') }}</p>
        @if (st('general.service_area'))
            <p class="inline-flex items-center gap-2"><x-ico name="pin" class="size-4" /> {{ st('general.service_area') }}</p>
        @endif
    </div>

    <div aria-hidden="true" class="pointer-events-none select-none overflow-hidden">
        <p class="display -mb-[0.22em] text-center text-[22vw] leading-none text-paper/[0.04]">ASYLUM</p>
    </div>
</footer>
