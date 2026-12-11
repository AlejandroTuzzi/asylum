<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\HasLocalizedFields;
use App\Support\Video;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    use CleansUpFiles, HasLocalizedFields;

    protected array $fileFields = ['image'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'caption' => 'array',
            'alt' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Texto alternativo (fotos) o título accesible (videos): el cargado → la descripción → el título.
     * No se ve en pantalla: lo leen Google y los lectores de pantalla.
     */
    public function altText(): string
    {
        return $this->tr('alt') ?: ($this->tr('caption') ?: ($this->tr('title') ?: 'Asylum Murales'));
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort');
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function isVertical(): bool
    {
        return $this->orientation === 'vertical';
    }

    /** Miniatura: imagen propia o, si es video sin imagen, la de YouTube. */
    public function thumbnailUrl(): ?string
    {
        return media_url($this->image) ?? Video::thumbnail($this->video_url);
    }
}
