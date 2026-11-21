<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Ajustes editables desde el back office, agrupados por clave
 * (general, hero, home, pages, seo, ai, form). Se cachean hasta que se guardan.
 */
class Settings
{
    protected const CACHE_KEY = 'site-settings';

    protected ?array $groups = null;

    public function all(): array
    {
        if ($this->groups !== null) {
            return $this->groups;
        }

        try {
            return $this->groups = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()
                ->pluck('value', 'key')
                ->map(fn ($v) => is_array($v) ? $v : [])
                ->all());
        } catch (Throwable) {
            // Antes de migrar la base (instalación) no hay tabla todavía.
            return $this->groups = [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->all(), $key, $default);
    }

    public function group(string $group): array
    {
        return $this->all()[$group] ?? [];
    }

    public function put(string $group, array $value): void
    {
        Setting::query()->updateOrCreate(['key' => $group], ['value' => $value]);
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->groups = null;
    }
}
