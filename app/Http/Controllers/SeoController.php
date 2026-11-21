<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Work;
use App\Support\Locales;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = [];

            foreach (['home', 'brands', 'works', 'gallery', 'process', 'about', 'faq', 'news', 'meeting'] as $key) {
                $urls[] = [
                    'loc' => collect(Locales::codes())->mapWithKeys(fn ($l) => [$l => route("{$l}.{$key}")])->all(),
                    'priority' => $key === 'home' ? '1.0' : '0.8',
                ];
            }

            foreach (Work::published()->get() as $work) {
                $urls[] = [
                    'loc' => collect(Locales::codes())->mapWithKeys(fn ($l) => [$l => $work->url($l)])->all(),
                    'lastmod' => $work->updated_at,
                    'priority' => '0.7',
                ];
            }

            foreach (Article::query()->where('status', 'published')->where('published_at', '<=', now())->get() as $article) {
                $loc = collect(Locales::codes())->mapWithKeys(fn ($l) => [$l => $article->url($l)])->filter()->all();
                if ($loc) {
                    $urls[] = ['loc' => $loc, 'lastmod' => $article->updated_at, 'priority' => '0.6'];
                }
            }

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = setting('seo.indexable', true) === false
            ? ['User-agent: *', 'Disallow: /']
            : ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', 'Allow: /', '', 'Sitemap: ' . route('sitemap')];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** llms.txt: resumen para buscadores de IA (sección 9 del brief). */
    public function llms(): Response
    {
        app()->setLocale('es');

        $out = ["# Asylum Murales", ''];
        $out[] = '> ' . (st('seo.canonical') ?? 'Estudio de murales dirigido por el artista Lucas «Asylum» Bertone, con base en Córdoba, Argentina, y obras en Argentina y Brasil.');
        $out[] = '';
        $out[] = 'Contacto: ' . collect([setting('general.email'), setting('general.whatsapp') ? 'WhatsApp ' . setting('general.whatsapp') : null, setting('general.instagram')])->filter()->implode(' · ');
        $out[] = 'Zona de servicio: ' . (st('general.service_area') ?? 'Córdoba, Argentina y Brasil');
        $out[] = '';
        $out[] = '## Páginas';
        foreach (['brands' => 'Murales para marcas', 'works' => 'Obras', 'process' => 'Cómo trabajamos', 'about' => 'Sobre Asylum', 'faq' => 'Preguntas frecuentes', 'meeting' => 'Reunión estratégica'] as $key => $label) {
            $out[] = "- [{$label}](" . route("es.{$key}") . ')' . (st("seo.pages.{$key}.description") ? ': ' . st("seo.pages.{$key}.description") : '');
        }
        $out[] = '- [Versão em português](' . route('pt.home') . ')';
        $out[] = '';
        $out[] = '## Servicios';
        foreach (Service::active()->get() as $s) {
            $out[] = '- ' . $s->tr('title') . ': ' . $s->tr('description');
        }
        $out[] = '';
        $out[] = '## Obras';
        foreach (Work::published()->limit(20)->get() as $w) {
            $out[] = '- [' . $w->tr('title') . '](' . $w->url('es') . '): ' . $w->metaLine();
        }
        $out[] = '';
        $out[] = '## Preguntas frecuentes';
        foreach (Faq::published()->get() as $f) {
            $out[] = '### ' . $f->tr('question');
            $out[] = $f->tr('answer');
            $out[] = '';
        }

        return response(implode("\n", $out), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
