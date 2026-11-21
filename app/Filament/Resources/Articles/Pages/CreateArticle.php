<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->handlePublishDate($data);
    }

    protected function handlePublishDate(array $data): array
    {
        if (($data['status'] ?? null) === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        foreach (['es', 'pt'] as $l) {
            if (filled($data['title'][$l] ?? null) && blank($data['slug'][$l] ?? null)) {
                $data['slug'][$l] = \Illuminate\Support\Str::slug($data['title'][$l]);
            }
        }

        return $data;
    }
}
