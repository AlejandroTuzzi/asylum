<?php

namespace App\Support\Translation;

use App\Support\Settings;
use Illuminate\Contracts\Translation\Loader;

/**
 * Envuelve el cargador de traducciones de Laravel y le suma los textos editados
 * en el back office (ajuste «ui»). Solo afecta a las cadenas JSON (__('Texto')),
 * que son las del sitio público; las del panel de Filament no se tocan.
 */
class OverridableLoader implements Loader
{
    public function __construct(protected Loader $inner) {}

    public function load($locale, $group, $namespace = null)
    {
        $lines = $this->inner->load($locale, $group, $namespace);

        if ($group !== '*' || $namespace !== '*') {
            return $lines;
        }

        $overrides = array_filter(
            (array) app(Settings::class)->get("ui.{$locale}", []),
            fn ($value) => is_string($value) && trim($value) !== '',
        );

        return array_replace($lines, $overrides);
    }

    public function addNamespace($namespace, $hint)
    {
        $this->inner->addNamespace($namespace, $hint);
    }

    public function addJsonPath($path)
    {
        $this->inner->addJsonPath($path);
    }

    public function namespaces()
    {
        return $this->inner->namespaces();
    }

    public function __call(string $method, array $arguments): mixed
    {
        return $this->inner->{$method}(...$arguments);
    }
}
