{{-- 3 · Tres beneficios --}}
@php($benefits = setting('home.benefits', []))
@if ($benefits)
    <section id="benefits" class="py-20 sm:py-28">
        <div class="container-site">
            <div class="grid gap-px overflow-hidden rounded-3xl bg-line md:grid-cols-3">
                @foreach ($benefits as $i => $b)
                    <article class="reveal group bg-paper p-8 transition-colors duration-500 hover:bg-white sm:p-10" style="--delay: {{ $i * 90 }}ms">
                        <span class="grid size-14 place-items-center rounded-2xl bg-ink text-paper transition duration-500 group-hover:-rotate-6 group-hover:bg-accent">
                            <x-ico :name="$b['icon'] ?? 'spark'" class="size-7" />
                        </span>
                        <h2 class="display mt-8 text-2xl sm:text-[1.75rem]">{{ localized($b['title'] ?? null) }}</h2>
                        <p class="mt-3 leading-relaxed text-muted">{{ localized($b['text'] ?? null) }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
