{{-- Cierre con botón a la reunión: se repite al final de cada página (pedido del brief) --}}
<section @isset($id) id="{{ $id }}" @endisset class="relative isolate overflow-hidden bg-ink text-paper">
    @if (! empty($image))
        <x-img :path="$image" alt="" sizes="100vw" class="absolute inset-0 -z-10 size-full object-cover opacity-45" />
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink via-ink/80 to-ink/30"></div>
    @else
        <div class="grain absolute inset-0 -z-10"></div>
        <div class="absolute -top-1/2 -right-1/4 -z-10 size-[70vw] rounded-full bg-accent/25 blur-[120px]"></div>
    @endif
    <div class="container-site py-24 sm:py-32">
        <div class="max-w-3xl">
            <h2 class="display reveal text-5xl text-balance sm:text-6xl lg:text-7xl">{{ $title }}</h2>
            @if (! empty($text))
                <p class="reveal mt-6 max-w-xl text-lg leading-relaxed text-paper/80 sm:text-xl" style="--delay: 80ms">{{ $text }}</p>
            @endif
            <div class="reveal mt-10 flex flex-wrap items-center gap-x-6 gap-y-4" style="--delay: 160ms">
                <a href="{{ lroute('meeting') }}" class="btn btn-accent btn-lg" data-track="cta_meeting" data-track-location="closing">
                    <x-ico name="calendar" /> {{ __('Agendá tu reunión estratégica') }}
                </a>
                @if (($whatsapp ?? true) && whatsapp_url())
                    <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 font-semibold text-paper/85 hover:text-paper" data-track="contact_whatsapp" data-track-location="closing">
                        <x-ico name="whatsapp" /> {{ st('meeting.whatsapp_title', __('¿Preferís escribirnos?')) }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
