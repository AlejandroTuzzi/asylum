<x-filament-panels::page>
    <div class="am-chat">
        {{-- Conversaciones --}}
        <aside class="am-chat__sidebar">
            <x-filament::button wire:click="newConversation" icon="heroicon-o-plus" class="w-full">
                Nueva conversación
            </x-filament::button>

            <nav class="am-chat__list">
                @forelse ($this->conversations as $c)
                    <div wire:key="conv-{{ $c->id }}" @class(['am-chat__item', 'is-active' => $c->id === $conversationId])>
                        <button type="button" wire:click="selectConversation({{ $c->id }})" class="am-chat__item-title" title="{{ $c->title }}">
                            {{ $c->title }}
                            <small>{{ $c->updated_at->diffForHumans() }}</small>
                        </button>
                        <button type="button" wire:click="deleteConversation({{ $c->id }})" wire:confirm="¿Borrar esta conversación?" class="am-chat__item-delete" title="Borrar">
                            <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                        </button>
                    </div>
                @empty
                    <p class="am-chat__empty-list">Tus conversaciones van a aparecer acá.</p>
                @endforelse
            </nav>
        </aside>

        {{-- Mensajes --}}
        <section class="am-chat__main">
            @unless ($this->isConfigured())
                <div class="am-chat__warning">
                    <x-filament::icon icon="heroicon-o-key" class="h-5 w-5" />
                    <span>Para usar el chat, cargá la clave de la API de OpenAI en
                        <a href="{{ $this->settingsUrl() }}" class="underline font-semibold">Ajustes › Inteligencia artificial</a>.</span>
                </div>
            @endunless

            <div class="am-chat__messages" id="am-chat-messages"
                 x-data
                 x-init="const toEnd = () => $el.scrollTop = $el.scrollHeight; toEnd(); new MutationObserver(toEnd).observe($el, { childList: true, subtree: true })">
                @if ($this->chatMessages->isEmpty())
                    <div class="am-chat__welcome">
                        <div class="am-chat__welcome-icon">
                            <x-filament::icon icon="heroicon-o-sparkles" class="h-8 w-8" />
                        </div>
                        <h2>¿En qué te ayudo hoy?</h2>
                        <p>Conozco la voz de marca de Asylum: voseo, palabras a usar y evitar, y nunca invento cifras ni precios.</p>
                        <div class="am-chat__prompts">
                            @foreach (\App\Filament\Pages\AiChat::PROMPTS as $label => $prompt)
                                <button type="button" wire:click="usePrompt(@js($label))" class="am-chat__prompt">{{ $label }}</button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @foreach ($this->chatMessages as $m)
                    <div wire:key="msg-{{ $m->id }}" @class(['am-msg', 'am-msg--user' => $m->role === 'user', 'am-msg--ai' => $m->role !== 'user'])>
                        <div class="am-msg__bubble">
                            @if ($m->role === 'user')
                                {!! nl2br(e($m->content)) !!}
                            @else
                                <div class="am-prose">{!! $this->renderMarkdown($m->content) !!}</div>
                                <div class="am-msg__actions" x-data="{ copied: false }">
                                    <button type="button" x-on:click="navigator.clipboard.writeText(@js($m->content)); copied = true; setTimeout(() => copied = false, 1500)">
                                        <x-filament::icon icon="heroicon-o-clipboard-document" class="h-4 w-4" />
                                        <span x-text="copied ? '¡Copiado!' : 'Copiar'"></span>
                                    </button>
                                    <button type="button" wire:click="toArticle({{ $m->id }})" wire:loading.attr="disabled" wire:target="toArticle({{ $m->id }})">
                                        <x-filament::icon icon="heroicon-o-newspaper" class="h-4 w-4" />
                                        <span wire:loading.remove wire:target="toArticle({{ $m->id }})">Crear artículo con esto</span>
                                        <span wire:loading wire:target="toArticle({{ $m->id }})">Creando borrador…</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if ($thinking)
                    <div class="am-msg am-msg--ai">
                        <div class="am-msg__bubble am-typing"><span></span><span></span><span></span></div>
                    </div>
                @endif
            </div>

            <form wire:submit="send" class="am-chat__composer">
                <textarea wire:model="message" rows="2" placeholder="Escribí tu mensaje… (Enter envía, Shift+Enter hace un salto de línea)"
                          x-data x-on:keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); $wire.send() }"
                          @disabled(! $this->isConfigured())></textarea>
                <x-filament::button type="submit" icon="heroicon-o-paper-airplane" :disabled="! $this->isConfigured()" wire:loading.attr="disabled" wire:target="send,reply">
                    Enviar
                </x-filament::button>
            </form>
        </section>
    </div>
</x-filament-panels::page>
