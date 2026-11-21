<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Settings\AiSettings;
use App\Filament\Resources\Articles\ArticleResource;
use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Article;
use App\Support\Ai\BrandVoice;
use App\Support\Ai\ContentAssistant;
use App\Support\Ai\OpenAi;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Throwable;
use UnitEnum;

class AiChat extends Page
{
    protected string $view = 'filament.pages.ai-chat';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Asistente IA';

    protected static ?string $navigationLabel = 'Chat con ChatGPT';

    protected static ?string $title = 'Asistente de contenidos';

    protected static ?string $slug = 'asistente';

    protected static ?int $navigationSort = 1;

    public ?int $conversationId = null;

    public string $message = '';

    public bool $thinking = false;

    public const PROMPTS = [
        'Ideas de artículos' => 'Proponé 8 ideas de artículos para la sección Novedades que ayuden a posicionar «murales para empresas en Córdoba» y «photo points para restaurantes». Para cada una: título, palabra clave principal y por qué la buscaría un cliente.',
        'Post de Instagram' => 'Escribí un post de Instagram para mostrar una obra terminada. Dejá [DATO A CONFIRMAR] donde falten cliente, ciudad o m². Incluí 12 hashtags.',
        'Caso de obra' => 'Ayudame a redactar un caso para la sección Obras con la estructura: El desafío, La idea, Cómo lo hicimos, El resultado. Hacéme las preguntas que necesites primero.',
        'Responder a un cliente' => 'Un cliente preguntó por WhatsApp cuánto cuesta un mural. Escribí una respuesta cercana que no dé precios y lo invite a agendar la reunión estratégica.',
        'Traducir al portugués' => 'Traducí al portugués de Brasil (usando «você») este texto, manteniendo el tono de marca: ',
        'Hashtags' => 'Sugerí 15 hashtags para un mural en un restaurante de Córdoba, mezclando nicho, locales y de alcance medio.',
    ];

    public function mount(): void
    {
        $this->conversationId = $this->conversations->first()?->id;
    }

    #[Computed]
    public function conversations(): Collection
    {
        return AiConversation::query()->where('user_id', auth()->id())->latest('updated_at')->limit(40)->get();
    }

    #[Computed]
    public function chatMessages(): Collection
    {
        if (! $this->conversationId) {
            return collect();
        }

        return AiMessage::query()->where('ai_conversation_id', $this->conversationId)
            ->whereHas('conversation', fn ($q) => $q->where('user_id', auth()->id()))
            ->orderBy('id')->get();
    }

    public function isConfigured(): bool
    {
        return OpenAi::isConfigured();
    }

    public function settingsUrl(): string
    {
        return AiSettings::getUrl();
    }

    public function newConversation(): void
    {
        $this->conversationId = null;
        $this->message = '';
    }

    public function selectConversation(int $id): void
    {
        if (AiConversation::where('user_id', auth()->id())->whereKey($id)->exists()) {
            $this->conversationId = $id;
        }
    }

    public function deleteConversation(int $id): void
    {
        AiConversation::where('user_id', auth()->id())->whereKey($id)->delete();

        if ($this->conversationId === $id) {
            $this->conversationId = $this->conversations->first()?->id;
        }
        unset($this->conversations);
    }

    public function usePrompt(string $label): void
    {
        $this->message = self::PROMPTS[$label] ?? '';
    }

    /** Paso 1: guarda el mensaje (aparece al instante) y pide la respuesta. */
    public function send(): void
    {
        $text = trim($this->message);

        if ($text === '' || $this->thinking) {
            return;
        }

        if (! $this->isConfigured()) {
            Notification::make()->title('Falta la clave de OpenAI')->body('Cargala en Ajustes › Inteligencia artificial.')->warning()->send();

            return;
        }

        $conversation = $this->conversationId
            ? AiConversation::where('user_id', auth()->id())->findOrFail($this->conversationId)
            : AiConversation::create(['user_id' => auth()->id(), 'title' => Str::limit($text, 60)]);

        $conversation->messages()->create(['role' => 'user', 'content' => Str::limit($text, 20000, '')]);
        $conversation->touch();

        $this->conversationId = $conversation->id;
        $this->message = '';
        $this->thinking = true;
        unset($this->conversations, $this->chatMessages);

        $this->js('$wire.reply()');
    }

    /** Paso 2: llama a ChatGPT con el historial y la voz de marca. */
    public function reply(): void
    {
        if (! $this->conversationId) {
            $this->thinking = false;

            return;
        }

        try {
            $history = $this->chatMessages->take(-30)
                ->map(fn (AiMessage $m) => ['role' => $m->role, 'content' => $m->content])
                ->values()->all();

            $result = app(OpenAi::class)->chat([
                ['role' => 'system', 'content' => BrandVoice::system() . "\n\nEstás chateando con el equipo de Asylum dentro del back office. Respondé en el idioma en que te escriban, con formato Markdown claro."],
                ...$history,
            ]);

            AiMessage::create([
                'ai_conversation_id' => $this->conversationId,
                'role' => 'assistant',
                'content' => $result['content'],
                'tokens' => $result['tokens'],
            ]);
        } catch (Throwable $e) {
            Notification::make()->title('ChatGPT no respondió')->body($e->getMessage())->danger()->send();
        }

        $this->thinking = false;
        unset($this->chatMessages, $this->conversations);
    }

    /** Convierte una respuesta del chat en un borrador de artículo. */
    public function toArticle(int $messageId): void
    {
        $message = AiMessage::query()->whereKey($messageId)
            ->whereHas('conversation', fn ($q) => $q->where('user_id', auth()->id()))->first();

        if (! $message) {
            return;
        }

        try {
            $a = app(ContentAssistant::class)->articleFromText($message->content, 'es');

            $article = Article::create([
                'title' => ['es' => $a['title']],
                'slug' => ['es' => $a['slug']],
                'excerpt' => ['es' => $a['excerpt']],
                'body' => ['es' => $a['body']],
                'meta_title' => ['es' => $a['meta_title']],
                'meta_description' => ['es' => $a['meta_description']],
                'focus_keyword' => $a['focus_keyword'],
                'keywords' => $a['keywords'],
                'hashtags' => $a['hashtags'],
                'status' => 'draft',
                'ai_assisted' => true,
            ]);

            Notification::make()->title('Borrador creado')->body('Revisalo y publicalo cuando esté listo.')->success()->send();
            $this->redirect(ArticleResource::getUrl('edit', ['record' => $article]));
        } catch (Throwable $e) {
            Notification::make()->title('No se pudo crear el artículo')->body($e->getMessage())->danger()->send();
        }
    }

    public function renderMarkdown(string $text): string
    {
        return Str::markdown($text, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }
}
