<?php

namespace App\Filament\Resources\Testimonials\Pages;

use App\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTestimonials extends ManageRecords
{
    protected static string $resource = TestimonialResource::class;

    public function getSubheading(): ?string
    {
        return 'Solo se publican los que tienen permiso del cliente.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Agregar testimonio')->modalWidth('3xl')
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
