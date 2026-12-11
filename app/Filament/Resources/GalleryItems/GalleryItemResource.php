<?php

namespace App\Filament\Resources\GalleryItems;

use App\Filament\Resources\GalleryItems\Pages\ManageGalleryItems;
use App\Filament\Support\Fields;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Work;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class GalleryItemResource extends Resource
{
    protected static ?string $model = GalleryItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Contenido';

    protected static ?string $modelLabel = 'elemento de galería';

    protected static ?string $pluralModelLabel = 'galería';

    protected static ?string $navigationLabel = 'Galería (fotos y videos)';

    protected static ?string $slug = 'galeria';

    protected static ?int $navigationSort = 2;

    public static function workOptions(): array
    {
        return Work::query()->orderBy('sort')->get()->mapWithKeys(fn ($w) => [$w->id => $w->tr('title') . ($w->client ? ' — ' . $w->client : '')])->all();
    }

    public static function serviceOptions(): array
    {
        return Service::query()->orderBy('sort')->get()->mapWithKeys(fn ($s) => [$s->id => $s->tr('title')])->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ToggleButtons::make('type')->label('Tipo')
                ->options(['image' => 'Foto', 'video' => 'Video (YouTube / Vimeo)'])
                ->icons(['image' => Heroicon::OutlinedPhoto, 'video' => Heroicon::OutlinedPlayCircle])
                ->default('image')->inline()->grouped()->live()->columnSpanFull(),

            Fields::videoUrl()->required()->visible(fn (Get $get) => $get('type') === 'video')->columnSpanFull(),

            Fields::image('image', 'gallery')
                ->label(fn (Get $get) => $get('type') === 'video' ? 'Miniatura (opcional: si no, se usa la de YouTube)' : 'Foto')
                ->required(fn (Get $get) => $get('type') === 'image')
                ->columnSpanFull(),

            Fields::orientation()->helperText('Vertical para Reels / Shorts o fotos de pie; horizontal para el resto.'),

            Grid::make(2)->schema([
                Select::make('work_id')->label('Obra')->options(fn () => self::workOptions())->searchable()->native(false),
                Select::make('service_id')->label('Tipo de obra (para filtrar)')->options(fn () => self::serviceOptions())->native(false),
            ])->columnSpanFull(),

            Fields::translatable(fn ($l) => [
                TextInput::make("title.{$l}")->label('Título (opcional)')->helperText('Se ve debajo de la foto o video.'),
                TextInput::make("caption.{$l}")->label('Epígrafe / descripción (opcional)')->helperText('Se ve en el visor, al ampliar.'),
                TextInput::make("alt.{$l}")
                    ->label(fn (Get $get) => $get('type') === 'video' ? 'Título del video (accesibilidad y SEO)' : 'Texto alternativo (accesibilidad y SEO)')
                    ->placeholder(fn (Get $get) => $get('type') === 'video'
                        ? 'Ej: Proceso del mural para Kultur Ensemble, Córdoba'
                        : 'Ej: Mural de colores en la fachada de un bar en Córdoba')
                    ->helperText('No se ve en pantalla: lo leen Google y las personas que usan lector de pantalla. Describí qué se ve en una frase. Si lo dejás vacío se usa el epígrafe o el título.'),
            ], 'gallery'),

            Toggle::make('is_published')->label('Visible en el sitio')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->contentGrid(['md' => 3, 'xl' => 5])
            ->paginated([24, 48, 96])
            ->columns([
                Stack::make([
                    ImageColumn::make('thumb')
                        ->state(fn (GalleryItem $record) => $record->thumbnailUrl())
                        ->imageHeight(170)->imageWidth('100%')
                        ->extraImgAttributes(['class' => 'rounded-xl object-cover w-full', 'loading' => 'lazy']),
                    TextColumn::make('type')->badge()
                        ->formatStateUsing(fn (GalleryItem $record) => ($record->isVideo() ? '▶ Video' : 'Foto') . ' · ' . ($record->isVertical() ? 'vertical' : 'horizontal'))
                        ->color(fn (GalleryItem $record) => $record->isVideo() ? 'danger' : 'gray'),
                    TextColumn::make('work.client')->size('xs')->color('gray')->placeholder('Sin obra'),
                ])->space(2),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tipo')->options(['image' => 'Fotos', 'video' => 'Videos']),
                SelectFilter::make('orientation')->label('Orientación')->options(['horizontal' => 'Horizontal', 'vertical' => 'Vertical']),
                SelectFilter::make('work_id')->label('Obra')->options(fn () => self::workOptions()),
            ])
            ->recordActions([
                EditAction::make()->iconButton()->modalWidth('3xl'),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('assign')->label('Asignar a una obra')->icon(Heroicon::OutlinedLink)
                        ->schema([Select::make('work_id')->label('Obra')->options(fn () => self::workOptions())->required()])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['work_id' => $data['work_id']]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('hide')->label('Ocultar')->icon(Heroicon::OutlinedEyeSlash)
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => false])),
                    BulkAction::make('show')->label('Mostrar')->icon(Heroicon::OutlinedEye)
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => true])),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('La galería está vacía')
            ->emptyStateDescription('Usá «Subir varias fotos» para cargar muchas de una vez, o «Agregar» para un video de YouTube.');
    }

    public static function getPages(): array
    {
        return ['index' => ManageGalleryItems::route('/')];
    }
}
