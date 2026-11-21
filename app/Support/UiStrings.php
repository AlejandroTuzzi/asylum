<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Catálogo de los textos fijos del sitio (botones, etiquetas, menús, mensajes).
 * Se arma leyendo las vistas y controladores públicos: cualquier __('…') nuevo
 * aparece solo en «Textos de la interfaz» del back office, agrupado por página.
 *
 * Las versiones editadas se guardan en el ajuste «ui» ({es: {texto: valor}, pt: {…}})
 * y las aplica App\Support\Translation\OverridableLoader.
 */
class UiStrings
{
    /** Orden y nombre de cada grupo, según el archivo donde aparece el texto. */
    public const AREAS = [
        'general' => 'Encabezado, pie, menú y avisos',
        'home' => 'Inicio',
        'works' => 'Obras y galería',
        'brands' => 'Murales para marcas',
        'process' => 'Cómo trabajamos',
        'about' => 'Sobre Asylum',
        'faq' => 'Preguntas frecuentes',
        'news' => 'Novedades',
        'meeting' => 'Reunión estratégica y formulario',
        'legal' => 'Privacidad y página 404',
    ];

    /** Fragmento de ruta → grupo (el primero que coincide gana). */
    protected const PATH_AREAS = [
        'site/home' => 'home',
        'site/works' => 'works',
        'site/gallery' => 'works',
        'partials/work-card' => 'works',
        'partials/gallery-grid' => 'works',
        'partials/lightbox' => 'works',
        'site/brands' => 'brands',
        'site/process' => 'process',
        'site/about' => 'about',
        'partials/press-list' => 'about',
        'site/faq' => 'faq',
        'site/news' => 'news',
        'partials/article-card' => 'news',
        'site/meeting' => 'meeting',
        'partials/cta' => 'meeting',
        'LeadController' => 'meeting',
        'site/privacy' => 'legal',
        'errors/' => 'legal',
    ];

    protected static ?array $catalog = null;

    /**
     * @return array<string, array<int, string>> grupo => textos originales (en español)
     */
    public static function catalog(): array
    {
        if (static::$catalog !== null) {
            return static::$catalog;
        }

        $files = collect([resource_path('views/site'), resource_path('views/errors')])
            ->filter(fn ($dir) => is_dir($dir))
            ->flatMap(fn ($dir) => File::allFiles($dir))
            ->map(fn ($file) => $file->getPathname())
            ->merge([app_path('Http/Controllers/SiteController.php'), app_path('Http/Controllers/LeadController.php')])
            ->filter(fn ($path) => is_file($path));

        $seen = [];
        $catalog = array_fill_keys(array_keys(self::AREAS), []);

        foreach ($files as $path) {
            $area = static::areaFor($path);
            preg_match_all("/__\\(\\s*'((?:\\\\.|[^'\\\\])+)'/u", File::get($path), $matches);

            foreach ($matches[1] as $raw) {
                $text = stripslashes($raw);
                if (isset($seen[$text])) {
                    continue;
                }
                $seen[$text] = true;
                $catalog[$area][] = $text;
            }
        }

        return static::$catalog = array_filter($catalog);
    }

    protected static function areaFor(string $path): string
    {
        $normalized = str_replace('\\', '/', $path);

        foreach (self::PATH_AREAS as $fragment => $area) {
            if (Str::contains($normalized, $fragment)) {
                return $area;
            }
        }

        return 'general';
    }

    /** Traducción al portugués que trae el sitio (lang/pt.json), para mostrarla como referencia. */
    public static function defaultPt(string $text): ?string
    {
        static $pt = null;
        $pt ??= json_decode((string) @file_get_contents(lang_path('pt.json')), true) ?: [];

        return $pt[$text] ?? null;
    }

    /** Clave segura para usar como nombre de campo (los textos tienen puntos y espacios). */
    public static function fieldKey(string $text): string
    {
        return 't' . substr(md5($text), 0, 12);
    }
}
