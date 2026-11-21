<div x-data="consentBanner" x-show="show" x-cloak
     x-transition:enter="transition duration-500 ease-out-soft" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
     class="fixed inset-x-3 bottom-3 z-[80] mx-auto max-w-xl rounded-2xl bg-ink p-5 text-paper shadow-2xl sm:bottom-6 md:right-auto md:left-6"
     role="dialog" aria-live="polite" aria-label="{{ __('Cookies') }}">
    <p class="text-sm leading-relaxed text-paper/85">
        {{ __('Usamos cookies de medición para entender cómo se usa el sitio y mejorarlo. Podés aceptarlas o seguir sin ellas.') }}
        <a href="{{ lroute('privacy') }}" class="underline underline-offset-2">{{ __('Privacidad') }}</a>
    </p>
    <div class="mt-4 flex gap-2">
        <button type="button" class="btn btn-accent !px-5 !py-2.5" x-on:click="accept()">{{ __('Aceptar') }}</button>
        <button type="button" class="btn btn-ghost !px-5 !py-2.5" x-on:click="reject()">{{ __('Rechazar') }}</button>
    </div>
</div>
