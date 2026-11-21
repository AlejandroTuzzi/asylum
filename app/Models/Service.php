<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use CleansUpFiles, HasLocalizedFields;

    protected array $fileFields = ['image'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'card_text' => 'array',
            'description' => 'array',
            'ideal_for' => 'array',
            'size' => 'array',
            'duration' => 'array',
            'is_highlighted' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort');
    }
}
