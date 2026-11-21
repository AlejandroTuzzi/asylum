{{-- 8 · Lucas --}}
<section id="lucas" class="py-20 sm:py-28">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
        <div class="reveal relative">
            <div class="relative aspect-[4/5] overflow-hidden rounded-[2rem]">
                <x-img :path="setting('home.lucas_image') ?? setting('about.portrait')" :alt="__('Lucas «Asylum» Bertone')" sizes="(min-width: 1024px) 45vw, 100vw" class="absolute inset-0 size-full object-cover" />
            </div>
            <p class="absolute -right-3 -bottom-5 rotate-[-4deg] rounded-full bg-ink px-5 py-3 text-sm font-semibold text-paper shadow-xl sm:-right-6">
                {{ __('Lucas «Asylum» Bertone') }}
            </p>
        </div>
        <div>
            <h2 class="h-section reveal">{{ st('home.lucas_title', __('Detrás de cada obra hay un artista que lo da todo.')) }}</h2>
            <p class="lead reveal mt-6" style="--delay: 80ms">{{ st('home.lucas_text') }}</p>
            <a href="{{ lroute('about') }}" class="link-arrow reveal mt-8" style="--delay: 160ms">{{ st('home.lucas_link', __('Conocé a Lucas')) }} <x-ico name="arrow" class="size-4" /></a>
        </div>
    </div>
</section>
