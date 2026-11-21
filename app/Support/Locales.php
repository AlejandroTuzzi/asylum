<?php

namespace App\Support;

/**
 * Idiomas del sitio. Español (Argentina) sin prefijo, portugués (Brasil) en /pt.
 * Para sumar inglés a futuro: agregar 'en' acá, en config/site.php (slugs) y lang/en.json.
 */
class Locales
{
    public const DEFAULT = 'es';

    public const ALL = [
        'es' => ['label' => 'ES', 'name' => 'Español', 'hreflang' => 'es-AR', 'og' => 'es_AR', 'prefix' => ''],
        'pt' => ['label' => 'PT', 'name' => 'Português', 'hreflang' => 'pt-BR', 'og' => 'pt_BR', 'prefix' => 'pt'],
    ];

    public static function codes(): array
    {
        return array_keys(self::ALL);
    }

    public static function hreflang(string $locale): string
    {
        return self::ALL[$locale]['hreflang'] ?? $locale;
    }

    /** Opciones para selects del back office. */
    public static function options(): array
    {
        return collect(self::ALL)->mapWithKeys(fn ($l, $code) => [$code => $l['name']])->all();
    }
}
