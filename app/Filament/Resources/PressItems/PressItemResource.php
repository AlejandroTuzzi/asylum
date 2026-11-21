<?php

namespace App\Filament\Resources\PressItems;

use App\Filament\Resources\PressItems\Pages\ManagePressItems;
use App\Filament\Support\Fields;
use App\Models\PressItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class PressItemResource extends Resource
{
    protected static ?string $model = PressItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Prensa';

    protected static ?string $modelLabel = 'nota de prensa';

    protected static ?string $pluralModelLabel = 'prensa';

    protected static ?string $slug = 'prensa';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('outlet')->label('Medio')->required(),
                DatePicker::make('published_on')->label('Fecha de la nota')->native(false)->helperText('El brief marca las fechas como a confirmar.'),
            ]),
            TextInput::make('url')->label('Enlace a la nota')->url(),
            Fields::translatable(fn ($l) => [
                TextInput::make("title.{$l}")->label('Titular')->required($l === 'es'),
            ], 'press'),
            Fields::image('logo', 'press')->label('Logo del medio (opcional)'),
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
                TextColumn::make('outlet')->label('Medio')->weight('bold')->description(fn (PressItem $record) => $record->tr('title'))->wrap(),
                TextColumn::make('published_on')->label('Fecha')->date('m/Y')->placeholder('A confirmar'),
                ToggleColumn::make('is_published')->label('Visible'),
            ])
            ->recordActions([EditAction::make()->modalWidth('3xl'), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePressItems::route('/')];
    }
}
