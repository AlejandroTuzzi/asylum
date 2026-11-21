<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Client;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\PressItem;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Work;
use App\Support\Locales;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function home(): View
    {
        $this->seo->page('home', 'Asylum Murales – Estudio de murales para marcas');
        $this->seo->image = setting('hero.mobile_image') ?? setting('hero.video_poster') ?? setting('hero.slides.0.image');
        $this->seo->addSchema(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Asylum Murales', 'url' => url('/'), 'inLanguage' => Locales::hreflang(app()->getLocale())]);

        $sections = collect(setting('home.sections', []))
            ->filter(fn ($s) => ($s['enabled'] ?? true))
            ->pluck('key')
            ->whenEmpty(fn () => collect(['trust', 'benefits', 'services', 'process', 'works', 'stats', 'lucas', 'press', 'testimonials', 'news', 'closing']));

        return view('site.home', [
            'transparentHeader' => true,
            'sections' => $sections,
            'services' => Service::active()->get(),
            'featured' => Work::published()->where('is_featured', true)->with('service')->limit((int) setting('home.works_count', 6))->get(),
            'trustClients' => Client::published()->where('in_trust_strip', true)->get(),
            'press' => PressItem::published()->limit(3)->get(),
            'testimonials' => Testimonial::published()->limit(3)->get(),
            'articles' => Article::published()->limit((int) setting('home.news_count', 3))->get(),
        ]);
    }

    public function works(): View
    {
        $this->seo->page('works', 'Obras: murales en Córdoba y Brasil');

        $works = Work::published()->with('service')->get();
        $services = Service::active()->whereHas('works', fn ($q) => $q->where('is_published', true))->get();

        $this->seo->addSchema($this->breadcrumbs([[st('works.title', __('Obras')), lroute('works')]]));

        return view('site.works.index', [
            'works' => $works,
            'services' => $services,
            'hasBrazil' => $works->contains(fn (Work $w) => $w->isBrazil()),
            'galleryCount' => GalleryItem::published()->count(),
        ]);
    }

    public function work(Work $work): View
    {
        abort_unless($work->is_published, 404);

        $work->load('service', 'galleryItems');
        $title = $work->tr('seo_title') ?: trim(($work->client ? $work->client . ' — ' : '') . $work->tr('title'));
        $this->seo->set($title, $work->tr('seo_description') ?: $work->tr('subtitle') ?: $work->tr('challenge'), $work->cover_image);
        $this->seo->type = 'article';

        $this->seo->addSchema(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'VisualArtwork',
            'name' => $work->tr('title'),
            'description' => $work->tr('subtitle'),
            'artform' => 'Mural',
            'image' => media_url($work->cover_image) ? url(media_url($work->cover_image)) : null,
            'dateCreated' => $work->year ? (string) $work->year : null,
            'locationCreated' => $work->city ? ['@type' => 'Place', 'name' => trim($work->city . ', ' . $work->country)] : null,
            'creator' => ['@type' => 'Person', 'name' => 'Lucas «Asylum» Bertone'],
            'artMedium' => $work->tr('materials'),
            'url' => $work->url(),
        ]));
        $this->seo->addSchema($this->breadcrumbs([[st('works.title', __('Obras')), lroute('works')], [$work->tr('title'), $work->url()]]));

        return view('site.works.show', [
            'work' => $work,
            'related' => $work->related(),
        ]);
    }

    public function gallery(): View
    {
        $this->seo->page('gallery', __('Galería') . ' – ' . __('murales en Argentina y Brasil'));

        return view('site.gallery', [
            'items' => GalleryItem::published()->with('work.service', 'service')->get(),
            'services' => Service::active()->whereHas('works')->get(),
        ]);
    }

    public function brands(): View
    {
        $this->seo->page('brands', 'Murales para marcas y empresas');
        $services = Service::active()->with(['works' => fn ($q) => $q->where('is_published', true)->orderBy('sort')->limit(2)])->get();

        $this->seo->addSchema([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'itemListElement' => $services->values()->map(fn (Service $s, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => array_filter([
                    '@type' => 'Service',
                    'name' => $s->tr('title'),
                    'description' => $s->tr('description'),
                    'serviceType' => 'Mural',
                    'provider' => ['@id' => url('/') . '#organization'],
                    'areaServed' => ['Argentina', 'Brasil'],
                ]),
            ])->all(),
        ]);

        return view('site.brands', ['services' => $services]);
    }

    public function process(): View
    {
        $this->seo->page('process', 'Cómo trabajamos');

        return view('site.process');
    }

    public function about(): View
    {
        $this->seo->page('about', 'Lucas «Asylum» Bertone, muralista');
        $this->seo->image = setting('about.portrait');
        $this->seo->addSchema(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Lucas «Asylum» Bertone',
            'alternateName' => 'Asylum',
            'jobTitle' => app()->getLocale() === 'pt' ? 'Artista muralista' : 'Artista muralista',
            'worksFor' => ['@id' => url('/') . '#organization'],
            'homeLocation' => ['@type' => 'Place', 'name' => 'Córdoba, Argentina'],
            'image' => setting('about.portrait') ? url(media_url(setting('about.portrait'))) : null,
            'sameAs' => array_values(array_filter([setting('general.instagram'), setting('general.behance'), setting('general.linkedin')])),
        ]));

        return view('site.about', [
            'press' => PressItem::published()->get(),
            'clients' => Client::published()->get()->groupBy('kind'),
        ]);
    }

    public function faq(): View
    {
        $this->seo->page('faq', 'Preguntas frecuentes sobre murales');
        $faqs = Faq::published()->get();

        $this->seo->addSchema([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn (Faq $f) => [
                '@type' => 'Question',
                'name' => $f->tr('question'),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->tr('answer')],
            ])->all(),
        ]);

        return view('site.faq', ['faqs' => $faqs]);
    }

    public function news(): View
    {
        $this->seo->page('news', __('Novedades'));

        $tag = is_string(request('tag')) ? mb_substr(request('tag'), 0, 60) : null;

        $articles = Article::published()
            ->when($tag, fn ($q) => $q->whereJsonContains('hashtags', $tag))
            ->paginate(9)
            ->withQueryString();

        // Las páginas filtradas por hashtag no se indexan (evita contenido duplicado).
        $this->seo->noindex = (bool) $tag;

        return view('site.news.index', ['articles' => $articles, 'tag' => $tag]);
    }

    public function article(string $slug): View
    {
        $locale = app()->getLocale();
        $article = Article::query()->where("slug->{$locale}", $slug)->first();

        abort_unless($article && $article->isPublished() && $article->hasLocale('title', $locale), 404);

        $this->seo->set(
            $article->tr('meta_title') ?: $article->tr('title'),
            $article->tr('meta_description') ?: $article->tr('excerpt'),
            $article->cover_image,
        );
        $this->seo->type = 'article';
        $this->seo->alternates(collect(Locales::codes())->mapWithKeys(fn ($l) => [$l => $article->url($l)])->all());

        $this->seo->addSchema(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $article->tr('title'),
            'description' => $article->tr('excerpt'),
            'image' => $article->cover_image ? url(media_url($article->cover_image)) : null,
            'datePublished' => $article->published_at?->toAtomString(),
            'dateModified' => $article->updated_at?->toAtomString(),
            'inLanguage' => Locales::hreflang($locale),
            'keywords' => implode(', ', array_filter([$article->focus_keyword, ...($article->keywords ?? [])])),
            'author' => ['@type' => 'Person', 'name' => 'Lucas «Asylum» Bertone', 'url' => lroute('about')],
            'publisher' => ['@id' => url('/') . '#organization'],
            'mainEntityOfPage' => $article->url(),
        ]));
        $this->seo->addSchema($this->breadcrumbs([[__('Novedades'), lroute('news')], [$article->tr('title'), $article->url()]]));

        return view('site.news.show', [
            'article' => $article,
            'more' => Article::published()->whereKeyNot($article->id)->limit(3)->get(),
        ]);
    }

    public function meeting(): View
    {
        $this->seo->page('meeting', 'Agendá tu reunión estratégica');

        return view('site.meeting', [
            'formStartedAt' => encrypt(now()->timestamp),
        ]);
    }

    public function privacy(): View
    {
        $this->seo->page('privacy', __('Privacidad'));

        return view('site.privacy');
    }

    /** @param array<int, array{0: string, 1: string}> $items */
    protected function breadcrumbs(array $items): array
    {
        array_unshift($items, [__('Inicio'), lroute('home')]);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => Str::limit(strip_tags((string) $item[0]), 80),
                'item' => $item[1],
            ])->all(),
        ];
    }
}
