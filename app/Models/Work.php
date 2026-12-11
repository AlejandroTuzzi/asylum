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
            'cover_alt' => 'array',
            'video_title' => 'array',
            'credits' => 'array',
            'seo_title' => 'array',
            'seo_description' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'client_permission' => 'boolean',
        ];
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

    /** Texto alternativo de la portada: el cargado o, si falta, «Título – Cliente». */
    public function coverAlt(): string
    {
        return $this->tr('cover_alt') ?: trim($this->tr('title') . ($this->client ? ' – ' . $this->client : ''));
    }

    /** Texto alternativo de una foto de proceso: alt → epígrafe → título de la obra. */
    public function processImageAlt(array $photo): string
    {
        return localized($photo['alt'] ?? null) ?: (localized($photo['caption'] ?? null) ?: (string) $this->tr('title'));
    }

    /** Título accesible del video (lo leen los lectores de pantalla y Google). */
    public function videoTitle(): string
    {
        return $this->tr('video_title') ?: trim($this->tr('title') . ' – video');
    }

    public function url(?string $locale = null): string
    {
        // La URL pública usa el slug ({work:slug}); el back office usa el id (clave por defecto).
        return lroute('works.show', ['work' => $this->slug], $locale);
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
