<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use CleansUpFiles, HasLocalizedFields;

    protected array $fileFields = ['photo'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['quote' => 'array', 'is_published' => 'boolean', 'has_permission' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->where('has_permission', true)->orderBy('sort');
    }
}
