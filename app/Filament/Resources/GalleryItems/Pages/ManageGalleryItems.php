<?php

namespace App\Filament\Resources\GalleryItems\Pages;

use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Support\Fields;
use App\Models\GalleryItem;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class ManageGalleryItems extends ManageRecords
{
    protected static string $resource = GalleryItemResource::class;

    public function getSubheading(): ?string
    {
        return 'Arrastrá las tarjetas para cambiar el orden en el sitio. Las fotos se optimizan solas al subirlas.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('bulkUpload')
                ->label('Subir varias fotos')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->modalHeading('Subir varias fotos a la galería')
                ->modalDescription('Soltá todas las fotos juntas. La orientación (horizontal o vertical) se detecta sola.')
                ->modalWidth('4xl')
                ->schema([
                    Fields::images('images', 'gallery')->label('Fotos')->required()->maxFiles(40),
                    Grid::make(2)->schema([
                        Select::make('work_id')->label('Obra (opcional)')->options(fn () => GalleryItemResource::workOptions())->searchable()->native(false),
                        Select::make('service_id')->label('Tipo de obra (opcional)')->options(fn () => GalleryItemResource::serviceOptions())->native(false),
                    ]),
                ])
                ->action(function (array $data) {
                    $sort = (int) GalleryItem::max('sort');
                    $disk = Storage::disk('public');

                    foreach ($data['images'] as $path) {
                        $size = @getimagesize($disk->path($path));
                        GalleryItem::create([
                            'type' => 'image',
                            'image' => $path,
                            'orientation' => ($size && $size[1] > $size[0]) ? 'vertical' : 'horizontal',
                            'work_id' => $data['work_id'] ?? null,
                            'service_id' => $data['service_id'] ?? null,
                            'sort' => ++$sort,
                        ]);
                    }

                    Notification::make()->title(count($data['images']) . ' fotos agregadas')->success()->send();
                }),
            CreateAction::make()->label('Agregar foto o video')->modalWidth('3xl')
                ->mutateDataUsing(function (array $data) {
                    $data['sort'] = (int) GalleryItem::max('sort') + 1;

                    return $data;
                }),
        ];
    }
}
