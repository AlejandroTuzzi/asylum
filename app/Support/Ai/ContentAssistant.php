<?php

namespace App\Support\Ai;

use Illuminate\Support\Str;

/**
 * Tareas de contenido con IA para el back office: artículos SEO,
 * hashtags y palabras clave, traducción al portugués y metadatos.
 */
class ContentAssistant
{
    public function __construct(protected OpenAi $ai) {}

    protected function languageName(string $locale): string
    {
        return $locale === 'pt' ? 'portugués de Brasil (usá «você»)' : 'español de Argentina (con voseo)';
    }

    protected const ARTICLE_SHAPE = <<<'TXT'
Respondé SOLO con un objeto JSON con estas claves:
{
 "title": "título atractivo, con la palabra clave principal, máx. 65 caracteres",
 "slug": "url-corta-sin-acentos",
 "excerpt": "resumen de 1 o 2 frases, máx. 200 caracteres",
 "body_html": "cuerpo del artículo en HTML semántico: <h2>, <h3>, <p>, <ul><li>, <strong>, <blockquote>. Sin <h1>, sin estilos, sin <html>/<body>. Incluí la palabra clave principal en el primer párrafo y en al menos un <h2>. Cerrá con un párrafo que invite a agendar la reunión estratégica.",
 "meta_title": "máx. 60 caracteres, termina en «– Asylum Murales» si entra",
 "meta_description": "entre 120 y 155 caracteres, con la palabra clave y una invitación a la acción",
 "focus_keyword": "palabra clave principal",
 "keywords": ["5 a 8 palabras clave secundarias y long tail, en minúscula"],
 "hashtags": ["8 a 12 hashtags SIN el símbolo #, mezcla de nicho y locales (Córdoba, Argentina, Brasil)"]
}
TXT;

    /** Genera un artículo completo orientado a SEO. */
    public function article(string $topic, ?string $keyword, string $audience, string $length, string $locale, ?string $notes = null): array
    {
        $words = ['corto' => '450 a 600', 'medio' => '800 a 1000', 'largo' => '1200 a 1500'][$length] ?? '800 a 1000';

        $prompt = "Escribí un artículo para la sección Novedades del sitio web, en {$this->languageName($locale)}.\n"
            . "Tema: {$topic}\n"
            . ($keyword ? "Palabra clave principal: {$keyword}\n" : "Elegí vos la palabra clave principal con más intención de búsqueda.\n")
            . "Público: {$audience}\n"
            . "Extensión: {$words} palabras.\n"
            . ($notes ? "Datos reales y notas del equipo (usalos, no inventes otros): {$notes}\n" : '')
            . "Pensalo para posicionar en Google y en buscadores de IA: respondé preguntas concretas, usá subtítulos claros y una sección de preguntas frecuentes breve al final si aporta.\n\n"
            . self::ARTICLE_SHAPE;

        return $this->normalizeArticle($this->ai->json(BrandVoice::system(), $prompt));
    }

    /** Convierte un texto libre (por ejemplo, una respuesta del chat) en artículo. */
    public function articleFromText(string $text, string $locale = 'es'): array
    {
        $prompt = "Convertí este material en un artículo listo para publicar en Novedades, en {$this->languageName($locale)}. Respetá los datos; no agregues cifras nuevas.\n\nMATERIAL:\n{$text}\n\n" . self::ARTICLE_SHAPE;

        return $this->normalizeArticle($this->ai->json(BrandVoice::system(), $prompt));
    }

    /** Sugerencias SEO a partir del contenido actual. */
    public function seo(string $title, string $body, string $locale, ?string $keyword = null): array
    {
        $prompt = "Analizá este artículo (en {$this->languageName($locale)}) y sugerí cómo posicionarlo rápido.\n"
            . ($keyword ? "Palabra clave elegida: {$keyword}\n" : '')
            . "TÍTULO: {$title}\nCONTENIDO:\n" . Str::limit(strip_tags($body), 6000) . "\n\n"
            . 'Respondé SOLO con JSON: {"focus_keyword": "...", "keywords": ["5 a 8"], "hashtags": ["8 a 12 sin #"], "meta_title": "máx. 60 caracteres", "meta_description": "120 a 155 caracteres", "tips": ["3 a 5 mejoras concretas y breves para el texto"]}';

        $data = $this->ai->json(BrandVoice::system(), $prompt);

        return [
            'focus_keyword' => (string) ($data['focus_keyword'] ?? ''),
            'keywords' => $this->cleanList($data['keywords'] ?? []),
            'hashtags' => $this->cleanHashtags($data['hashtags'] ?? []),
            'meta_title' => Str::limit((string) ($data['meta_title'] ?? ''), 70, ''),
            'meta_description' => Str::limit((string) ($data['meta_description'] ?? ''), 160, ''),
            'tips' => $this->cleanList($data['tips'] ?? []),
        ];
    }

    /**
     * Traduce campos de español a portugués de Brasil.
     *
     * @param  array<string, string>  $fields
     * @return array<string, string>
     */
    public function translate(array $fields, string $to = 'pt'): array
    {
        $fields = array_filter($fields, fn ($v) => filled($v));

        if ($fields === []) {
            return [];
        }

        $prompt = "Traducí al {$this->languageName($to)} los valores de este JSON, manteniendo las claves, el HTML y el tono de marca. Glosario: estudio de murales = estúdio de murais; reunión estratégica = reunião estratégica; boceto = esboço; propuesta = proposta; presupuesto = orçamento; andamios o grúa = andaimes ou guindaste; photo point = photo point. Si hay un campo «slug», devolvé un slug en portugués sin acentos. Respondé SOLO con el JSON traducido.\n\n"
            . json_encode($fields, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $data = $this->ai->json(BrandVoice::system(), $prompt);

        return collect($data)->only(array_keys($fields))->map(fn ($v) => is_string($v) ? $v : '')->all();
    }

    protected function normalizeArticle(array $data): array
    {
        $title = trim((string) ($data['title'] ?? ''));

        return [
            'title' => $title,
            'slug' => Str::slug((string) ($data['slug'] ?? $title)),
            'excerpt' => trim((string) ($data['excerpt'] ?? '')),
            'body' => $this->cleanHtml((string) ($data['body_html'] ?? $data['body'] ?? '')),
            'meta_title' => Str::limit(trim((string) ($data['meta_title'] ?? $title)), 70, ''),
            'meta_description' => Str::limit(trim((string) ($data['meta_description'] ?? '')), 160, ''),
            'focus_keyword' => trim((string) ($data['focus_keyword'] ?? '')),
            'keywords' => $this->cleanList($data['keywords'] ?? []),
            'hashtags' => $this->cleanHashtags($data['hashtags'] ?? []),
        ];
    }

    /** Solo etiquetas seguras de contenido. */
    public function cleanHtml(string $html): string
    {
        $html = preg_replace('~<(script|style|iframe)[^>]*>.*?</\1>~is', '', $html);
        $html = strip_tags($html, '<h2><h3><h4><p><ul><ol><li><strong><em><b><i><a><blockquote><br>');

        // Quita atributos peligrosos (on*, style) y javascript: en enlaces.
        $html = preg_replace('~\s(on\w+|style)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)~i', '', $html);

        return preg_replace('~href\s*=\s*(["\'])\s*javascript:[^"\']*\1~i', 'href="#"', $html);
    }

    protected function cleanList(mixed $list): array
    {
        return collect(is_array($list) ? $list : explode(',', (string) $list))
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    protected function cleanHashtags(mixed $list): array
    {
        return collect($this->cleanList($list))
            ->map(fn ($v) => preg_replace('/[^\pL\pN_]/u', '', ltrim($v, '#')))
            ->filter()
            ->unique(fn ($v) => mb_strtolower($v))
            ->values()
            ->all();
    }
}
