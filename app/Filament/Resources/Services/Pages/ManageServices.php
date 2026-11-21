<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageServices extends ManageRecords
{
    protected static string $resource = ServiceResource::class;

    public function getSubheading(): ?string
    {
        return 'Arrastrá las filas para cambiar el orden en Inicio y en Murales para marcas.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Agregar servicio')->modalWidth('3xl')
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
