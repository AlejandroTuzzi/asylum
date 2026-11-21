<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageFaqs extends ManageRecords
{
    protected static string $resource = FaqResource::class;

    public function getSubheading(): ?string
    {
        return 'Arrastrá para ordenar. Se publican como lista desplegable con datos estructurados FAQPage para Google.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Agregar pregunta')->modalWidth('3xl')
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
