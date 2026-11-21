<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Novedades: artículos del blog (con asistente de IA y SEO). */
class Article extends Model
{
    use CleansUpFiles, HasLocalizedFields;

    protected array $fileFields = ['cover_image'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'slug' => 'array',
            'excerpt' => 'array',
            'body' => 'array',
            'keywords' => 'array',
            'hashtags' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'published_at' => 'datetime',
            'ai_assisted' => 'boolean',
        ];
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    /** Publicado y con contenido en el idioma actual. */
    public function scopePublished(Builder $query, ?string $locale = null): Builder
    {
        $locale ??= app()->getLocale();

        return $query->where('status', 'published')
            ->where('published_at', '<=', now())
            // Solo artículos con título en ese idioma (en MySQL un null de JSON se lee como 'null').
            ->whereNotNull("title->{$locale}")
            ->whereNotIn("title->{$locale}", ['', 'null'])
            ->orderByDesc('published_at');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at && $this->published_at->isPast();
    }

    public function slugFor(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return ($this->slug[$locale] ?? null) ?: Str::slug((string) ($this->title[$locale] ?? '')) ?: null;
    }

    public function url(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $slug = $this->slugFor($locale);

        return $slug && $this->hasLocale('title', $locale) ? lroute('news.show', $slug, $locale) : null;
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->tr('body'))) / 200));
    }
}
