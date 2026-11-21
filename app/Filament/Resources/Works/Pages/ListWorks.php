<?php

namespace App\Filament\Resources\Works\Pages;

use App\Filament\Resources\Works\WorkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorks extends ListRecords
{
    protected static string $resource = WorkResource::class;

    public function getSubheading(): ?string
    {
        return 'Arrastrá las filas para ordenar cómo aparecen en el sitio.';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Nueva obra')];
    }
}
