<?php

namespace App\Filament\Resources\Clients;

use App\Filament\Resources\Clients\Pages\ManageClients;
use App\Models\Client;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Clientes y logos';

    protected static ?string $modelLabel = 'cliente';

    protected static ?string $pluralModelLabel = 'clientes y logos';

    protected static ?string $slug = 'clientes';

    protected static ?int $navigationSort = 6;

    public const KINDS = ['institution' => 'Institución', 'brand' => 'Marca', 'social' => 'Impacto social'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')->label('Nombre')->required(),
                Select::make('kind')->label('Tipo')->options(self::KINDS)->default('brand')->native(false),
                TextInput::make('url')->label('Sitio web (opcional)')->url(),
                FileUpload::make('logo')->label('Logo')->disk('public')->directory('clients')->visibility('public')
                    ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp'])
                    ->helperText('SVG o PNG con fondo transparente. En el sitio se muestra en gris.'),
            ]),
            Toggle::make('in_trust_strip')->label('Mostrar en la franja de confianza del Inicio'),
            Toggle::make('is_published')->label('Visible')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->columns([
                ImageColumn::make('logo')->label('')->disk('public')->imageHeight(32),
                TextColumn::make('name')->label('Nombre')->weight('bold')->searchable(),
                TextColumn::make('kind')->label('Tipo')->badge()->formatStateUsing(fn ($state) => self::KINDS[$state] ?? $state)->color('gray'),
                ToggleColumn::make('in_trust_strip')->label('En franja'),
                ToggleColumn::make('is_published')->label('Visible'),
            ])
            ->filters([SelectFilter::make('kind')->label('Tipo')->options(self::KINDS)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageClients::route('/')];
    }
}
