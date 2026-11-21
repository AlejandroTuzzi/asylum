<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Obra / caso de estudio. */
class Work extends Model
{
    use CleansUpFiles, HasLocalizedFields;

    protected array $fileFields = ['cover_image', 'process_images.*.image'];

    public const SEGMENTS = [
        'grande' => 'Gran empresa / marca',
        'pyme' => 'PyME',
        'particular' => 'Particular',
        'institucion' => 'Institución / municipio',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'subtitle' => 'array',
            'duration' => 'array',
            'materials' => 'array',
            'challenge' => 'array',
            'idea' => 'array',
            'process' => 'array',
            'result' => 'array',
            'quote' => 'array',
            'process_images' => 'array',
            'credits' => 'array',
            'seo_title' => 'array',
            'seo_description' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'client_permission' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort')->orderByDesc('year');
    }

    public function isBrazil(): bool
    {
        return in_array(mb_strtolower((string) $this->country), ['brasil', 'brazil'], true);
    }

    /** «Cliente · Ciudad, País · Año» */
    public function metaLine(): string
    {
        $place = collect([$this->city, $this->country])->filter()->implode(', ');

        return collect([$this->client, $place, $this->year])->filter()->implode(' · ');
    }

    public function url(?string $locale = null): string
    {
        return lroute('works.show', $this, $locale);
    }

    /** Obras relacionadas: mismo servicio o mismo tipo de cliente. */
    public function related(int $limit = 3)
    {
        return static::published()
            ->with('service')
            ->whereKeyNot($this->getKey())
            ->where(fn ($q) => $q->where('service_id', $this->service_id)->orWhere('segment', $this->segment))
            ->limit($limit)
            ->get();
    }
}
