<?php

namespace App\Models\Concerns;

use App\Support\ImageOptimizer;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

/**
 * Borra del disco las imágenes reemplazadas o de registros eliminados
 * (y sus variantes optimizadas), para no llenar el hosting de archivos huérfanos.
 * Cada modelo declara: protected array $fileFields = ['cover_image', 'process_images.*.image'];
 */
trait CleansUpFiles
{
    public static function bootCleansUpFiles(): void
    {
        static::updated(function (self $model) {
            $before = $model->collectFiles($model->getOriginal());
            $after = $model->collectFiles($model->getAttributes(), fresh: true);
            $model->deleteFiles(array_diff($before, $after));
        });

        static::deleted(fn (self $model) => $model->deleteFiles($model->collectFiles($model->getAttributes(), fresh: true)));

        static::saved(fn () => Cache::forget('sitemap.xml'));
        static::deleted(fn () => Cache::forget('sitemap.xml'));
    }

    protected function collectFiles(array $attributes, bool $fresh = false): array
    {
        $files = [];

        foreach ($this->fileFields ?? [] as $field) {
            $column = str($field)->before('.')->toString();
            $value = $attributes[$column] ?? null;

            if ($fresh && is_string($value) && $this->hasCast($column, ['array', 'json'])) {
                $value = json_decode($value, true);
            }

            if (str_contains($field, '.')) {
                $value = data_get([$column => $value], $field);
            }

            foreach (Arr::wrap($value) as $path) {
                if (is_string($path) && $path !== '') {
                    $files[] = $path;
                }
            }
        }

        return array_values(array_unique($files));
    }

    protected function deleteFiles(array $paths): void
    {
        $optimizer = app(ImageOptimizer::class);
        $columns = collect($this->fileFields ?? [])->map(fn ($f) => str($f)->before('.')->toString())->unique();

        foreach ($paths as $path) {
            if (str_starts_with($path, 'http')) {
                continue;
            }

            // Si otro registro usa la misma imagen (por ejemplo, una obra duplicada), no se borra.
            $inUse = static::query()->whereKeyNot($this->getKey())
                ->where(fn ($q) => $columns->each(fn ($c) => $q->orWhere($c, 'like', '%' . addcslashes($path, '%_\\') . '%')))
                ->exists();

            if (! $inUse) {
                $optimizer->delete($path);
            }
        }
    }
}
