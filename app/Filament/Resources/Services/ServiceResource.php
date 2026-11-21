<?php

namespace App\Filament\Resources\Services;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Filament\Support\Fields;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class ServiceResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Contenido';

    protected static ?string $navigationLabel = 'Servicios';

    protected static ?string $modelLabel = 'servicio';

    protected static ?string $pluralModelLabel = 'servicios';

    protected static ?string $slug = 'servicios';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->schema([
                Fields::image('image', 'services')->label('Foto')->columnSpan(1),
                Grid::make(1)->columnSpan(2)->schema([
                    TextInput::make('key')->label('Identificador (para filtros de Obras)')->required()->unique(ignoreRecord: true)->alphaDash(),
                    Toggle::make('is_highlighted')->label('Mostrar con peso visual completo')->helperText('El brief pide que «Decorativos» vaya último y con menos peso.'),
                    Toggle::make('is_active')->label('Visible')->default(true),
                ]),
            ])->columnSpanFull(),
            Fields::translatable(fn ($l) => [
                TextInput::make("title.{$l}")->label('Nombre')->required($l === 'es'),
                Textarea::make("card_text.{$l}")->label('Texto corto (tarjeta en Inicio)')->rows(2),
                Textarea::make("description.{$l}")->label('Descripción (Murales para marcas)')->rows(4),
                Textarea::make("ideal_for.{$l}")->label('Ideal para')->rows(2),
                Grid::make(2)->schema([
                    TextInput::make("size.{$l}")->label('Tamaño'),
                    TextInput::make("duration.{$l}")->label('Tiempo promedio'),
                ]),
            ], 'service'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageHeight(56)->imageWidth(80)->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                TextColumn::make('title')->label('Servicio')->formatStateUsing(fn (Service $record) => $record->tr('title'))
                    ->description(fn (Service $record) => $record->tr('card_text'))->wrap(),
                TextColumn::make('duration')->label('Tiempo')->formatStateUsing(fn (Service $record) => $record->tr('duration')),
                TextColumn::make('works_count')->label('Obras')->counts('works')->badge(),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->recordActions([EditAction::make()->modalWidth('4xl')]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
