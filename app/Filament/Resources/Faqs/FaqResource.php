<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Filament\Support\Fields;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class FaqResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Preguntas frecuentes';

    protected static ?string $modelLabel = 'pregunta';

    protected static ?string $pluralModelLabel = 'preguntas frecuentes';

    protected static ?string $slug = 'preguntas-frecuentes';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Fields::translatable(fn ($l) => [
                TextInput::make("question.{$l}")->label('Pregunta')->required($l === 'es'),
                Textarea::make("answer.{$l}")->label('Respuesta')->rows(4)->required($l === 'es'),
            ], 'faq'),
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
                TextColumn::make('question')->label('Pregunta')->formatStateUsing(fn (Faq $record) => $record->tr('question'))
                    ->description(fn (Faq $record) => \Illuminate\Support\Str::limit($record->tr('answer'), 110))->wrap(),
                ToggleColumn::make('is_published')->label('Visible'),
            ])
            ->recordActions([EditAction::make()->modalWidth('3xl'), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageFaqs::route('/')];
    }
}
