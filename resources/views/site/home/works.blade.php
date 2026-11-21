{{-- 6 · Obras destacadas --}}
@if ($featured->isNotEmpty())
    <section id="works" class="pb-20 sm:pb-28">
        <div class="container-site">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="h-section reveal max-w-3xl">{{ st('home.works_title', __('Obras que ya trabajan para sus marcas.')) }}</h2>
                <a href="{{ lroute('works') }}" class="link-arrow reveal shrink-0">{{ st('home.works_link', __('Ver todas las obras')) }} <x-ico name="arrow" class="size-4" /></a>
            </div>
            <div class="mt-14 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $i => $work)
                    @include('site.partials.work-card', ['work' => $work])
                @endforeach
            </div>
        </div>
    </section>
@endif
