<?php

namespace App\Filament\Resources\Clients\Pages;

use App\Filament\Resources\Clients\ClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageClients extends ManageRecords
{
    protected static string $resource = ClientResource::class;

    public function getSubheading(): ?string
    {
        return 'Los marcados «En franja» aparecen en la franja de confianza del Inicio, en gris.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Agregar cliente')->modalWidth('3xl')
                ->mutateDataUsing(function (array $data) {
                    $model = static::getResource()::getModel();
                    if (in_array('sort', (new $model)->getFillable()) || \Illuminate\Support\Facades\Schema::hasColumn((new $model)->getTable(), 'sort')) {
                        $data['sort'] = (int) $model::max('sort') + 1;
                    }

                    return $data;
                }),
        ];
    }
}
