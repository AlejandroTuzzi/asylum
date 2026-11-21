<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('Ver en el sitio')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                ->url(fn () => $this->record->url('es') ?? $this->record->url('pt'))->openUrlInNewTab()->visible(fn () => $this->record->isPublished()),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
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
