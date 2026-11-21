<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Filament\Support\Fields;
use App\Models\Testimonial;
use App\Models\Work;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftEllipsis;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Testimonios';

    protected static ?string $modelLabel = 'testimonio';

    protected static ?string $pluralModelLabel = 'testimonios';

    protected static ?string $slug = 'testimonios';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Fields::translatable(fn ($l) => [
                Textarea::make("quote.{$l}")->label('Cita')->rows(3)->required($l === 'es'),
            ], 'testimonial'),
            Grid::make(3)->schema([
                TextInput::make('author')->label('Nombre')->required(),
                TextInput::make('role')->label('Cargo'),
                TextInput::make('company')->label('Empresa'),
            ]),
            Grid::make(2)->schema([
                Fields::image('photo', 'testimonials')->label('Foto o logo'),
                Select::make('work_id')->label('Obra relacionada')->options(fn () => Work::query()->get()->mapWithKeys(fn ($w) => [$w->id => $w->tr('title')]))->native(false),
            ]),
            Grid::make(2)->schema([
                Fields::videoUrl()->label('Video testimonio (opcional)'),
                Fields::orientation('video_orientation')->default('vertical'),
            ]),
            Toggle::make('has_permission')->label('El cliente dio permiso para publicarlo')->live()
                ->helperText('Regla del brief: si no hay permiso, no se muestra. No se inventa.'),
            Toggle::make('is_published')->label('Visible')->disabled(fn (Get $get) => ! $get('has_permission')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->columns([
                TextColumn::make('quote')->label('Cita')->formatStateUsing(fn (Testimonial $record) => '«' . Str::limit($record->tr('quote'), 100) . '»')
                    ->description(fn (Testimonial $record) => collect([$record->author, $record->role, $record->company])->filter()->implode(' · '))->wrap(),
                IconColumn::make('has_permission')->label('Permiso')->boolean(),
                IconColumn::make('video_url')->label('Video')->icon(fn ($state) => $state ? Heroicon::OutlinedPlayCircle : null),
                ToggleColumn::make('is_published')->label('Visible')->disabled(fn (Testimonial $record) => ! $record->has_permission),
            ])
            ->recordActions([EditAction::make()->modalWidth('3xl'), DeleteAction::make()])
            ->emptyStateHeading('Sin testimonios todavía')
            ->emptyStateDescription('Mientras no haya testimonios con permiso, el bloque no aparece en el sitio.');
    }

    public static function getPages(): array
    {
        return ['index' => ManageTestimonials::route('/')];
    }
}
