<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Lead;
use App\Models\Work;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(Settings::class)->put('home', ['sections' => [['key' => 'works', 'enabled' => true], ['key' => 'closing', 'enabled' => true]]]);
        app(Settings::class)->put('form', ['budget_ranges' => [['label' => ['es' => 'Menos de $2 millones', 'pt' => 'Menos']]]]);

        Work::create([
            'slug' => 'obra-prueba', 'title' => ['es' => 'Obra de prueba', 'pt' => 'Obra de teste'],
            'client' => 'Cliente', 'city' => 'Córdoba', 'is_published' => true, 'is_featured' => true,
        ]);
        Work::create(['slug' => 'borrador', 'title' => ['es' => 'Borrador'], 'is_published' => false]);

        Article::create([
            'title' => ['es' => 'Artículo ES', 'pt' => 'Artigo PT'], 'slug' => ['es' => 'articulo-es', 'pt' => 'artigo-pt'],
            'body' => ['es' => '<p>Hola</p>', 'pt' => '<p>Olá</p>'], 'status' => 'published', 'published_at' => now()->subDay(),
        ]);
    }

    public function test_public_pages_load_in_both_languages(): void
    {
        foreach (['/', '/obras', '/obras/obra-prueba', '/galeria', '/murales-para-marcas', '/como-trabajamos', '/sobre-asylum',
            '/preguntas-frecuentes', '/novedades', '/novedades/articulo-es', '/reunion-estrategica', '/privacidad',
            '/pt', '/pt/obras', '/pt/murais-para-marcas', '/pt/novidades/artigo-pt', '/pt/reuniao-estrategica'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_alt_texts_reach_the_public_html(): void
    {
        $work = Work::create([
            'slug' => 'mural-alt', 'title' => ['es' => 'Mural Alt'], 'is_published' => true, 'cover_image' => 'works/portada.webp',
            'cover_alt' => ['es' => 'Fachada pintada de naranja', 'pt' => 'Fachada pintada de laranja'],
            'process_images' => [
                ['image' => 'works/p1.webp', 'caption' => ['es' => 'Boceto'], 'alt' => ['es' => 'Boceto a lápiz sobre papel']],
                ['image' => 'works/p2.webp', 'caption' => ['es' => 'Pared lista']],
            ],
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'video_title' => ['es' => 'Así pintamos la fachada'],
        ]);
        GalleryItem::create(['type' => 'image', 'image' => 'gallery/g1.webp', 'title' => ['es' => 'Foto'], 'alt' => ['es' => 'Mural de un tigre en una medianera']]);

        $this->get($work->url('es'))->assertOk()
            ->assertSee('alt="Fachada pintada de naranja"', false)
            ->assertSee('alt="Boceto a lápiz sobre papel"', false)
            ->assertSee('alt="Pared lista"', false) // sin alt propio: usa el epígrafe
            ->assertSee('title="Así pintamos la fachada"', false);
        $this->get($work->url('pt'))->assertOk()->assertSee('alt="Fachada pintada de laranja"', false);
        $this->get('/galeria')->assertOk()->assertSee('alt="Mural de un tigre en una medianera"', false);
    }

    public function test_hidden_content_returns_404(): void
    {
        $this->get('/obras/borrador')->assertNotFound();
        $this->get('/novedades/artigo-pt')->assertNotFound(); // slug PT en la URL ES
        $this->get('/una-pagina-que-no-existe')->assertNotFound()->assertSee('Esta pared todavía está en blanco.');
    }

    public function test_language_alternates_and_structured_data(): void
    {
        $this->get('/novedades/articulo-es')
            ->assertSee('hreflang="pt-BR" href="' . url('/pt/novidades/artigo-pt') . '"', false)
            ->assertSee('"@type":"BlogPosting"', false);

        $this->get('/pt')->assertSee('lang="pt-BR"', false)->assertSee('Agende sua reunião estratégica');
        $this->get('/preguntas-frecuentes')->assertSee('FAQPage');
    }

    public function test_seo_files(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('obras/obra-prueba')->assertDontSee('borrador')->assertSee('xhtml:link', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
        $this->get('/llms.txt')->assertOk()->assertSee('# Asylum Murales');
    }

    public function test_lead_form_saves_and_notifies(): void
    {
        Mail::fake();

        $this->post('/reunion-estrategica', [
            '_started' => encrypt(now()->subSeconds(10)->timestamp),
            'name' => 'María', 'email' => 'maria@example.com', 'consent' => '1', 'utm_source' => 'google',
        ])->assertRedirect()->assertSessionHas('lead_sent', 'María');

        $lead = Lead::sole();
        $this->assertSame('new', $lead->status);
        $this->assertSame(['utm_source' => 'google'], $lead->utm);
        Mail::assertSent(\App\Mail\NewLeadMail::class);
    }

    public function test_lead_form_validates_and_blocks_bots(): void
    {
        $started = encrypt(now()->subSeconds(10)->timestamp);

        $this->post('/reunion-estrategica', ['_started' => $started, 'name' => 'X'])->assertSessionHasErrors(['email', 'consent']);

        // Campo trampa completo o envío instantáneo: no se guarda nada.
        $this->post('/reunion-estrategica', ['_started' => $started, 'name' => 'Bot', 'email' => 'b@x.com', 'consent' => 1, 'website' => 'spam']);
        $this->post('/reunion-estrategica', ['_started' => encrypt(now()->timestamp), 'name' => 'Bot', 'email' => 'b@x.com', 'consent' => 1]);
        $this->assertSame(0, Lead::count());
    }
}
