<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Chequeo SEO en vivo (sin IA) para el editor de artículos.
 */
class SeoAnalyzer
{
    /**
     * @return array{score: int, checks: array<int, array{ok: bool, label: string}>}
     */
    public static function analyze(?string $title, ?string $metaTitle, ?string $metaDescription, ?string $body, ?string $keyword, ?string $slug): array
    {
        $kw = Str::lower(trim((string) $keyword));
        $text = Str::lower(strip_tags((string) $body));
        $words = str_word_count(Str::ascii($text));
        $metaTitle = $metaTitle ?: $title;
        $mtLen = mb_strlen((string) $metaTitle);
        $mdLen = mb_strlen((string) $metaDescription);
        $firstParagraph = Str::lower(strip_tags(Str::before((string) $body, '</p>')));
        $h2 = preg_match_all('~<h2[^>]*>(.*?)</h2>~is', (string) $body, $m) ? Str::lower(strip_tags(implode(' ', $m[1]))) : '';
        $occurrences = $kw !== '' ? substr_count($text, $kw) : 0;
        $density = $words > 0 && $kw !== '' ? round($occurrences * max(1, str_word_count(Str::ascii($kw))) / $words * 100, 1) : 0;

        $checks = [
            ['ok' => $kw !== '', 'label' => 'Tiene palabra clave principal'],
            ['ok' => $kw !== '' && Str::contains(Str::lower((string) $title), $kw), 'label' => 'La palabra clave está en el título'],
            ['ok' => $kw !== '' && Str::contains($firstParagraph, $kw), 'label' => 'La palabra clave aparece en el primer párrafo'],
            ['ok' => $kw !== '' && Str::contains($h2, $kw), 'label' => 'La palabra clave aparece en un subtítulo (H2)'],
            ['ok' => $kw !== '' && Str::contains((string) $slug, Str::slug($kw)), 'label' => 'La URL contiene la palabra clave'],
            ['ok' => $density >= 0.5 && $density <= 2.5, 'label' => "Densidad de palabra clave entre 0,5 % y 2,5 % (actual: {$density} %)"],
            ['ok' => $mtLen >= 30 && $mtLen <= 60, 'label' => "Título SEO de 30 a 60 caracteres (actual: {$mtLen})"],
            ['ok' => $mdLen >= 120 && $mdLen <= 160, 'label' => "Meta descripción de 120 a 160 caracteres (actual: {$mdLen})"],
            ['ok' => $words >= 600, 'label' => "Al menos 600 palabras (actual: {$words})"],
            ['ok' => substr_count((string) $body, '<h2') >= 2, 'label' => 'Al menos dos subtítulos H2'],
            ['ok' => Str::contains((string) $body, ['href="/', 'href="' . config('app.url')]), 'label' => 'Incluye un enlace interno (obras, servicios o reunión)'],
        ];

        $score = (int) round(collect($checks)->where('ok', true)->count() / count($checks) * 100);

        return ['score' => $score, 'checks' => $checks];
    }
}
