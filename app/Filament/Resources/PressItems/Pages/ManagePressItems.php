<?php

namespace App\Filament\Resources\PressItems\Pages;

use App\Filament\Resources\PressItems\PressItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePressItems extends ManageRecords
{
    protected static string $resource = PressItemResource::class;

    public function getSubheading(): ?string
    {
        return 'Medio, año y titular con enlace, como pide el brief.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Agregar nota')->modalWidth('3xl')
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
