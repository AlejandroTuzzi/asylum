<?php

use App\Support\Locales;
use App\Support\Settings;
use Illuminate\Support\Facades\Storage;

if (! function_exists('localized')) {
    /** Devuelve el valor en el idioma actual (o pedido) de un array {es, pt}. */
    function localized(mixed $value, ?string $locale = null): ?string
    {
        if ($value === null) {
            return null;
        }

        if (! is_array($value)) {
            return (string) $value;
        }

        $locale ??= app()->getLocale();

        $text = $value[$locale] ?? null;

        if (blank($text)) {
            $text = $value[Locales::DEFAULT] ?? null;
        }

        return is_string($text) ? $text : null;
    }
}

if (! function_exists('setting')) {
    /** Lee un ajuste guardado en el back office, ej: setting('general.whatsapp'). */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('st')) {
    /** Ajuste traducible ya resuelto al idioma actual: st('hero.title'). */
    function st(string $key, ?string $default = null): ?string
    {
        $value = setting($key);

        return filled(localized($value)) ? localized($value) : $default;
    }
}

if (! function_exists('lroute')) {
    /** URL de una ruta pública en el idioma actual (o en el pedido). */
    function lroute(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale . '.' . $name, $parameters);
    }
}

if (! function_exists('media_url')) {
    /** URL pública de un archivo subido (disco public) o URL absoluta tal cual. */
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $message = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) setting('general.whatsapp'));

        if (blank($number)) {
            return null;
        }

        $message ??= st('general.whatsapp_message');

        return 'https://wa.me/' . $number . ($message ? '?text=' . rawurlencode($message) : '');
    }
}
