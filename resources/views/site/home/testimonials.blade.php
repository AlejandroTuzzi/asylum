{{-- 10 · Testimonios: el bloque no se muestra si no hay testimonios con permiso (regla del brief) --}}
@if ($testimonials->isNotEmpty())
    <section id="testimonials" class="py-20 sm:py-28">
        <div class="container-site">
            @if (st('home.testimonials_title'))
                <h2 class="h-section reveal max-w-3xl">{{ st('home.testimonials_title') }}</h2>
            @endif
            <div class="mt-12 grid gap-6 md:grid-cols-{{ min(3, $testimonials->count()) }}">
                @foreach ($testimonials as $i => $t)
                    <figure class="reveal flex flex-col justify-between rounded-3xl bg-white p-8 shadow-[0_1px_0_rgb(20_18_16/0.06)]" style="--delay: {{ $i * 90 }}ms">
                        <blockquote class="display text-xl leading-snug sm:text-2xl">
                            <span class="text-accent">«</span>{{ $t->tr('quote') }}<span class="text-accent">»</span>
                        </blockquote>
                        <figcaption class="mt-8 flex items-center gap-4">
                            @if ($t->photo)
                                <x-img :path="$t->photo" :alt="$t->author" class="size-12 rounded-full object-cover" sizes="48px" />
                            @endif
                            <span>
                                <span class="block font-semibold">{{ $t->author }}</span>
                                <span class="text-sm text-muted">{{ collect([$t->role, $t->company])->filter()->implode(' · ') }}</span>
                            </span>
                            @if ($t->video_url && ($embed = \App\Support\Video::embedUrl($t->video_url, autoplay: true)))
                                <button type="button" class="ml-auto grid size-11 place-items-center rounded-full bg-ink text-paper transition hover:bg-accent"
                                        x-data x-on:click="$store.lightbox.show([{ type: 'video', embed: @js($embed), vertical: @js($t->video_orientation === 'vertical') }])"
                                        aria-label="{{ __('Ver video') }}">
                                    <x-ico name="play" class="size-4" />
                                </button>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif
