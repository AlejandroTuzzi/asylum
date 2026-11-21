<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Metadatos de la página actual: título, descripción, imagen, idiomas
 * alternativos (hreflang) y datos estructurados (JSON-LD).
 */
class Seo
{
    public ?string $title = null;

    public ?string $description = null;

    public ?string $image = null;

    public ?string $canonical = null;

    public string $type = 'website';

    public bool $noindex = false;

    /** @var array<string, string> locale => url */
    public array $alternates = [];

    /** @var array<int, array> */
    public array $schema = [];

    /** Carga título y descripción de Ajustes › SEO para una página. */
    public function page(string $key, ?string $fallbackTitle = null, ?string $fallbackDescription = null): static
    {
        $this->title = st("seo.pages.{$key}.title") ?? $fallbackTitle;
        $this->description = st("seo.pages.{$key}.description") ?? $fallbackDescription;

        return $this;
    }

    public function set(?string $title = null, ?string $description = null, ?string $image = null): static
    {
        $this->title = $title ?? $this->title;
        $this->description = $description ? Str::limit(trim(strip_tags($description)), 158) : $this->description;
        $this->image = $image ?? $this->image;

        return $this;
    }

    public function addSchema(array $schema): static
    {
        $this->schema[] = $schema;

        return $this;
    }

    public function alternates(array $alternates): static
    {
        $this->alternates = array_filter($alternates);

        return $this;
    }

    /** URLs equivalentes en los otros idiomas para la ruta actual. */
    public function resolvedAlternates(): array
    {
        if ($this->alternates) {
            return $this->alternates;
        }

        $route = Route::current();
        $name = $route?->getName();

        if (! $name || ! str_contains($name, '.')) {
            return [];
        }

        $base = Str::after($name, '.');
        $out = [];

        foreach (Locales::codes() as $locale) {
            if (Route::has("{$locale}.{$base}")) {
                $out[$locale] = route("{$locale}.{$base}", $route->parameters());
            }
        }

        return $out;
    }

    public function fullTitle(): string
    {
        $brand = 'Asylum Murales';
        $title = $this->title ?: $brand;

        return str_contains($title, $brand) ? $title : "{$title} – {$brand}";
    }

    public function imageUrl(): ?string
    {
        $image = $this->image ?? setting('seo.og_image');

        return $image ? url(media_url($image)) : null;
    }

    public function isIndexable(): bool
    {
        return ! $this->noindex && setting('seo.indexable', true) !== false;
    }
}
