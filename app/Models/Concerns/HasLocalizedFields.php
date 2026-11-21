<?php

namespace App\Models\Concerns;

/**
 * Campos traducibles guardados como JSON {"es": "...", "pt": "..."}.
 * `$model->tr('title')` devuelve el idioma actual y cae a español si falta.
 */
trait HasLocalizedFields
{
    public function tr(string $field, ?string $locale = null): ?string
    {
        return localized($this->getAttribute($field), $locale);
    }

    /** Verdadero si el campo tiene contenido en el idioma pedido (sin fallback). */
    public function hasLocale(string $field, string $locale): bool
    {
        $value = $this->getAttribute($field);

        return is_array($value) && filled($value[$locale] ?? null);
    }
}
