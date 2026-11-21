<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Optimiza cada imagen que se sube desde el back office:
 *  - corrige la rotación de cámara (EXIF) y borra metadatos,
 *  - la achica a un máximo de 2400 px,
 *  - la convierte a WebP (calidad 80),
 *  - genera variantes de 1280 y 640 px para srcset (carga rápida en celular).
 *
 * Resultado típico: una foto de 8 MB de celular queda en 250–450 KB.
 */
class ImageOptimizer
{
    public const MAX = 2400;

    public const VARIANTS = [1280, 640];

    public const QUALITY = 80;

    /** Tipos que se procesan; SVG, GIF animado y otros se guardan tal cual. */
    protected const PROCESSABLE = ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/heic', 'image/heif', 'image/bmp'];

    public function store(UploadedFile $file, string $directory = 'uploads', string $disk = 'public'): string
    {
        $directory = trim($directory, '/') . '/' . now()->format('Y/m');
        $mime = (string) $file->getMimeType();

        if (! in_array($mime, self::PROCESSABLE, true)) {
            return $file->storePublicly($directory, $disk);
        }

        try {
            return $this->storeOptimized($file->getRealPath(), $directory, $disk, $file->getClientOriginalName());
        } catch (Throwable $e) {
            report($e);

            // Si el servidor no puede procesarla, se guarda la original para no perder la carga.
            return $file->storePublicly($directory, $disk);
        }
    }

    /** Optimiza un archivo local ya existente (seeders, importaciones). */
    public function storeOptimized(string $sourcePath, string $directory, string $disk = 'public', ?string $originalName = null): string
    {
        $manager = $this->manager();
        $base = Str::slug(pathinfo($originalName ?? $sourcePath, PATHINFO_FILENAME)) ?: 'imagen';
        $name = Str::limit($base, 50, '') . '-' . Str::lower(Str::random(6));
        $storage = Storage::disk($disk);

        $image = $manager->decodePath($sourcePath);
        $image->scaleDown(self::MAX, self::MAX);
        $main = "{$directory}/{$name}.webp";
        $storage->put($main, (string) $image->encode(new WebpEncoder(self::QUALITY, strip: true)), 'public');

        foreach (self::VARIANTS as $width) {
            if ($image->width() <= $width) {
                continue;
            }
            $variant = $manager->decodePath($sourcePath);
            $variant->scaleDown($width, $width);
            $storage->put("{$directory}/{$name}-{$width}.webp", (string) $variant->encode(new WebpEncoder(self::QUALITY, strip: true)), 'public');
        }

        return $main;
    }

    /** Borra la imagen y sus variantes. */
    public function delete(?string $path, string $disk = 'public'): void
    {
        if (blank($path)) {
            return;
        }

        $storage = Storage::disk($disk);
        $storage->delete($path);

        foreach (self::VARIANTS as $width) {
            $storage->delete(self::variantPath($path, $width));
        }
    }

    public static function variantPath(string $path, int $width): string
    {
        return preg_replace('/\.webp$/', "-{$width}.webp", $path);
    }

    /** srcset para <img>, solo con las variantes que existen. */
    public static function srcset(?string $path, string $disk = 'public'): ?string
    {
        if (blank($path) || ! str_ends_with($path, '.webp') || str_starts_with($path, 'http')) {
            return null;
        }

        $storage = Storage::disk($disk);
        $sources = [];

        foreach (array_reverse(self::VARIANTS) as $width) {
            $variant = self::variantPath($path, $width);
            if ($storage->exists($variant)) {
                $sources[] = $storage->url($variant) . " {$width}w";
            }
        }

        if ($sources === []) {
            return null;
        }

        $sources[] = $storage->url($path) . ' ' . self::MAX . 'w';

        return implode(', ', $sources);
    }

    protected function manager(): ImageManager
    {
        $driver = extension_loaded('imagick') ? ImagickDriver::class : GdDriver::class;

        return ImageManager::usingDriver($driver, autoOrientation: true, strip: true);
    }
}
