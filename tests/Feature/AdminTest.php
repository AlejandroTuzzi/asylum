<?php

namespace Tests\Feature;

use App\Filament\Pages\AiChat;
use App\Filament\Pages\Settings\AiSettings;
use App\Filament\Pages\Settings\HeroSettings;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Works\Pages\CreateWork;
use App\Models\AiMessage;
use App\Models\Article;
use App\Models\Lead;
use App\Models\User;
use App\Models\Work;
use App\Support\Ai\ContentAssistant;
use App\Support\Ai\OpenAi;
use App\Support\ImageOptimizer;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_every_back_office_page_loads(): void
    {
        $work = Work::create(['slug' => 'w', 'title' => ['es' => 'W'], 'is_published' => true]);
        $article = Article::create(['title' => ['es' => 'A'], 'slug' => ['es' => 'a'], 'status' => 'draft']);
        $lead = Lead::create(['name' => 'L', 'email' => 'l@x.com']);

        foreach (['/admin', '/admin/portada', '/admin/inicio', '/admin/paginas', '/admin/ajustes', '/admin/seo', '/admin/ajustes-ia',
            '/admin/asistente', '/admin/obras', '/admin/obras/create', "/admin/obras/{$work->id}/edit", '/admin/galeria',
            '/admin/novedades', '/admin/novedades/create', "/admin/novedades/{$article->id}/edit", '/admin/servicios',
            '/admin/preguntas-frecuentes', '/admin/prensa', '/admin/clientes', '/admin/testimonios', '/admin/consultas',
            "/admin/consultas/{$lead->id}/edit", '/admin/usuarios', '/admin/textos-interfaz'] as $url) {
            $this->assertSame(200, $this->get($url)->status(), "Falla: {$url}");
        }
    }

    /** Los enlaces que arma el listado (no una URL escrita a mano) tienen que abrir la edición. */
    public function test_work_edit_links_from_the_list_open(): void
    {
        $work = Work::create(['slug' => 'mural-de-prueba', 'title' => ['es' => 'Mural de prueba'], 'is_published' => true]);

        $html = $this->get('/admin/obras')->assertOk()->getContent();
        $this->assertStringContainsString("/admin/obras/{$work->id}/edit", $html);
        $this->assertStringNotContainsString('/admin/obras/mural-de-prueba/edit', $html);
        $this->get("/admin/obras/{$work->id}/edit")->assertOk()->assertSee('Mural de prueba');

        // El sitio público sigue usando el slug.
        $this->assertStringEndsWith('/obras/mural-de-prueba', $work->url('es'));
        $this->get($work->url('es'))->assertOk();
    }

    public function test_guests_cannot_enter(): void
    {
        auth()->logout();
        $this->get('/admin/obras')->assertRedirect('/admin/login');
    }

    public function test_hero_settings_are_saved(): void
    {
        Livewire::test(HeroSettings::class)
            ->fillForm(['hero.mode' => 'youtube', 'hero.youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'hero.title.es' => 'Título nuevo', 'hero.show_text' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        app(Settings::class)->flush();
        $this->assertSame('youtube', setting('hero.mode'));
        $this->assertSame('Título nuevo', setting('hero.title.es'));

        Livewire::test(HeroSettings::class)
            ->fillForm(['hero.mode' => 'youtube', 'hero.youtube_url' => 'https://example.com/video'])
            ->call('save')
            ->assertHasFormErrors(['hero.youtube_url']);
    }

    public function test_openai_key_is_stored_encrypted(): void
    {
        Livewire::test(AiSettings::class)->fillForm(['ai.api_key' => 'sk-test-123', 'ai.model' => 'gpt-5-mini'])->call('save');
        app(Settings::class)->flush();

        $this->assertNotSame('sk-test-123', setting('ai.api_key'));
        $this->assertSame('sk-test-123', OpenAi::apiKey());
    }

    public function test_work_and_article_can_be_created(): void
    {
        Storage::fake('public');
        Livewire::test(CreateWork::class)
            ->fillForm(['title.es' => 'Mural Café', 'slug' => 'mural-cafe', 'cover_image' => UploadedFile::fake()->image('portada.jpg', 3000, 2000), 'is_published' => true])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertStringEndsWith('.webp', Work::firstWhere('slug', 'mural-cafe')->cover_image);
        $this->assertDatabaseHas('works', ['slug' => 'mural-cafe']);

        Livewire::test(CreateArticle::class)
            ->fillForm(['title.es' => 'Mi primer artículo', 'status' => 'published'])
            ->call('create')
            ->assertHasNoFormErrors();
        $article = Article::sole();
        $this->assertSame('mi-primer-articulo', $article->slug['es']);
        $this->assertNotNull($article->published_at);
    }

    public function test_images_are_optimized_to_webp_with_variants(): void
    {
        Storage::fake('public');
        $path = app(ImageOptimizer::class)->store(UploadedFile::fake()->image('foto celular.jpg', 4000, 3000), 'works');

        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertExists(ImageOptimizer::variantPath($path, 1280));
        Storage::disk('public')->assertExists(ImageOptimizer::variantPath($path, 640));
        [$w] = getimagesize(Storage::disk('public')->path($path));
        $this->assertSame(2400, $w);
    }

    public function test_ai_writes_seo_article_and_chat_replies(): void
    {
        app(Settings::class)->put('ai', ['api_key' => \Illuminate\Support\Facades\Crypt::encryptString('sk-x')]);

        Http::fake(['api.openai.com/*' => Http::sequence()
            ->push(['choices' => [['message' => ['content' => json_encode([
                'title' => 'Murales para restaurantes', 'slug' => 'murales-restaurantes', 'excerpt' => 'Resumen',
                'body_html' => '<h2>Hola</h2><p>Texto</p><script>alert(1)</script>', 'meta_title' => 'Meta', 'meta_description' => 'Desc',
                'focus_keyword' => 'murales para restaurantes', 'keywords' => ['a', 'b'], 'hashtags' => ['#murales', 'arte urbano'],
            ])]]], 'usage' => ['total_tokens' => 10]])
            ->push(['choices' => [['message' => ['content' => '¡Hola! Soy el asistente.']]], 'usage' => ['total_tokens' => 5]]),
        ]);

        $article = app(ContentAssistant::class)->article('Murales para restaurantes', null, 'PyMEs', 'corto', 'es');
        $this->assertSame('murales-restaurantes', $article['slug']);
        $this->assertStringNotContainsString('<script', $article['body']);
        $this->assertSame(['murales', 'arteurbano'], $article['hashtags']);

        Livewire::test(AiChat::class)->set('message', 'Hola')->call('send')->call('reply');
        $this->assertSame(['user', 'assistant'], AiMessage::orderBy('id')->pluck('role')->all());

        Http::assertSent(fn ($request) => str_contains($request['messages'][0]['content'] ?? '', 'voseo'));
    }

    public function test_ai_button_fills_the_article_editor_in_both_languages(): void
    {
        app(Settings::class)->put('ai', ['api_key' => \Illuminate\Support\Facades\Crypt::encryptString('sk-x')]);
        $article = json_encode([
            'title' => 'Murales para hoteles', 'slug' => 'murales-hoteles', 'excerpt' => 'Resumen', 'body_html' => '<h2>Por qué</h2><p>Texto del artículo.</p>',
            'meta_title' => 'Murales para hoteles', 'meta_description' => 'Descripción', 'focus_keyword' => 'murales para hoteles',
            'keywords' => ['mural hotel'], 'hashtags' => ['muraleshotel'],
        ]);
        $pt = json_encode(['title' => 'Murais para hotéis', 'slug' => 'murais-para-hoteis', 'excerpt' => 'Resumo', 'body' => '<h2>Por quê</h2><p>Texto.</p>', 'meta_title' => 'Murais', 'meta_description' => 'Descrição']);
        Http::fake(['api.openai.com/*' => Http::sequence()
            ->push(['choices' => [['message' => ['content' => $article]]]])
            ->push(['choices' => [['message' => ['content' => $pt]]]])]);

        Livewire::test(CreateArticle::class)
            ->callAction(\Filament\Actions\Testing\TestAction::make('aiWrite')->schemaComponent('ai-actions'), data: [
                'topic' => 'Murales para hoteles', 'audience' => array_key_first(\App\Filament\Resources\Articles\ArticleResource::AUDIENCES),
                'length' => 'corto', 'languages' => 'both',
            ])
            ->assertSchemaStateSet(['title.es' => 'Murales para hoteles', 'slug.pt' => 'murais-para-hoteis', 'focus_keyword' => 'murales para hoteles', 'hashtags' => ['muraleshotel']])
            ->call('create')
            ->assertHasNoFormErrors();

        $saved = Article::sole();
        $this->assertTrue($saved->ai_assisted);
        $this->assertStringContainsString('Texto del artículo', $saved->body['es']);
        $this->assertSame('Murais para hotéis', $saved->title['pt']);
    }
}
