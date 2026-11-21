<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PressItem extends Model
{
    use CleansUpFiles, HasLocalizedFields;

    protected array $fileFields = ['logo'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['title' => 'array', 'published_on' => 'date', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort');
    }
}
