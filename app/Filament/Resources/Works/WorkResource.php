<?php

namespace App\Filament\Resources\Works;

use App\Filament\Resources\Works\Pages\CreateWork;
use App\Filament\Resources\Works\Pages\EditWork;
use App\Filament\Resources\Works\Pages\ListWorks;
use App\Filament\Support\Fields;
use App\Models\Service;
use App\Models\Work;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class WorkResource extends Resource
{
    protected static ?string $model = Work::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected static string|UnitEnum|null $navigationGroup = 'Contenido';

    protected static ?string $navigationLabel = 'Obras';

    protected static ?string $modelLabel = 'obra';

    protected static ?string $pluralModelLabel = 'obras';

    protected static ?string $slug = 'obras';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'client';

    /** En el back office se edita por ID (el slug puede cambiar mientras se edita). */
    protected static ?string $recordRouteKeyName = 'id';

    public static function getGloballySearchableAttributes(): array
    {
        return ['client', 'city', 'slug'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->schema([
                Group::make()->columnSpan(2)->schema([
                    Section::make('El caso')
                        ->description('Plantilla del brief: se empieza por el problema, no por el dibujo. Solo datos reales.')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Fields::translatable(fn (string $l) => [
                                TextInput::make("title.{$l}")
                                    ->label('Nombre de la obra')
                                    ->required($l === 'es')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation) use ($l) {
                                        if ($l === 'es' && $operation === 'create' && blank($get('slug'))) {
                                            $set('slug', Str::slug(trim(($get('client') ? $get('client') . ' ' : '') . $state)));
                                        }
                                    }),
                                Textarea::make("subtitle.{$l}")->label('Bajada')->rows(2)
                                    ->placeholder('Un mural ‹tipo› para ‹cliente› que ‹resultado en una frase›.'),
                                Textarea::make("challenge.{$l}")->label('El desafío')->rows(3)->helperText('2 o 3 frases: qué necesitaba la marca o el espacio.'),
                                Textarea::make("idea.{$l}")->label('La idea')->rows(3)->helperText('2 o 3 frases: qué concepto se eligió y por qué encaja con la marca.'),
                                Textarea::make("process.{$l}")->label('Cómo lo hicimos')->rows(3)->helperText('Boceto, pared y obra. Datos de obra: m², días, andamio o grúa.'),
                                Textarea::make("result.{$l}")->label('El resultado')->rows(3)->helperText('Solo datos reales. Si no hay métricas, una cita del cliente. Nunca números inventados.'),
                                Textarea::make("quote.{$l}")->label('Comentario del cliente')->rows(2),
                            ], 'work'),
                            Grid::make(2)->schema([
                                TextInput::make('quote_author')->label('Autor del comentario'),
                                TextInput::make('quote_role')->label('Cargo / empresa'),
                            ]),
                        ]),

                    Section::make('Fotos de proceso')
                        ->description('3 a 5 fotos: boceto, pared y obra. Arrastrá para ordenar.')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([
                            Repeater::make('process_images')
                                ->hiddenLabel()
                                ->schema([
                                    Fields::image('image', 'works')->hiddenLabel()->required(),
                                    TextInput::make('caption.es')->label('Epígrafe (ES)')->placeholder('Boceto')
                                        ->helperText('Se ve debajo de la foto.'),
                                    TextInput::make('caption.pt')->label('Legenda (PT)'),
                                    TextInput::make('alt.es')->label('Texto alternativo (ES)')
                                        ->placeholder('Ej: Boceto del mural sobre la pared del bar')
                                        ->helperText('No se ve: lo leen Google y los lectores de pantalla. Vacío = se usa el epígrafe.'),
                                    TextInput::make('alt.pt')->label('Texto alternativo (PT)'),
                                ])
                                ->grid(3)
                                ->reorderableWithDragAndDrop()
                                ->collapsible()
                                ->addActionLabel('Agregar foto')
                                ->defaultItems(0),
                        ]),

                    Section::make('Video de la obra')
                        ->description('30 a 60 segundos, con subtítulos en español y portugués.')
                        ->icon(Heroicon::OutlinedPlayCircle)
                        ->schema([
                            Grid::make(2)->schema([
                                Fields::videoUrl(),
                                Fields::orientation('video_orientation'),
                                TextInput::make('video_title.es')->label('Título del video (ES)')
                                    ->placeholder('Ej: Así pintamos el mural de Kultur Ensemble')
                                    ->helperText('No se ve: lo leen Google y los lectores de pantalla. Vacío = «Título de la obra – video».'),
                                TextInput::make('video_title.pt')->label('Título do vídeo (PT)'),
                            ]),
                        ])->collapsible(),

                    Section::make('Créditos')
                        ->description('«Asylum» y artistas invitados con su arroba. Solo con permiso.')
                        ->icon(Heroicon::OutlinedUsers)
                        ->schema([
                            Repeater::make('credits')->hiddenLabel()->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')->label('Nombre')->required(),
                                    TextInput::make('handle')->label('Instagram')->prefix('@'),
                                ]),
                            ])->reorderableWithDragAndDrop()->addActionLabel('Agregar artista')->defaultItems(0),
                        ])->collapsible()->collapsed(),
                ]),

                Group::make()->columnSpan(1)->schema([
                    Section::make('Publicación')->icon(Heroicon::OutlinedEye)->schema([
                        Toggle::make('is_published')->label('Publicada'),
                        Toggle::make('is_featured')->label('Destacada en Inicio'),
                        Toggle::make('client_permission')->label('Hay permiso del cliente para nombrarla')
                            ->helperText('El brief pide permiso para nombrar cada obra.'),
                        TextInput::make('slug')->label('URL')->prefix('/obras/')->required()->unique(ignoreRecord: true)
                            ->rule('alpha_dash')->helperText('Se completa sola con el cliente y el nombre.'),
                    ]),
                    Section::make('Portada')->schema([
                        Fields::image('cover_image', 'works')->hiddenLabel()->required(),
                        TextInput::make('cover_alt.es')->label('Texto alternativo (ES)')
                            ->placeholder('Ej: Mural colorido en la fachada del Colegio Corazón de María')
                            ->helperText('No se ve en pantalla: lo leen Google y los lectores de pantalla. Vacío = «Título – Cliente».'),
                        TextInput::make('cover_alt.pt')->label('Texto alternativo (PT)'),
                    ]),
                    Section::make('Ficha')->icon(Heroicon::OutlinedClipboardDocumentList)->schema([
                        TextInput::make('client')->label('Cliente'),
                        Grid::make(2)->schema([
                            TextInput::make('city')->label('Ciudad'),
                            Select::make('country')->label('País')->options(['Argentina' => 'Argentina', 'Brasil' => 'Brasil', 'Otro' => 'Otro'])->default('Argentina')->native(false),
                            TextInput::make('year')->label('Año')->numeric()->minValue(2010)->maxValue(2100),
                            TextInput::make('surface_m2')->label('Superficie')->numeric()->suffix('m²'),
                        ]),
                        Select::make('service_id')->label('Tipo de obra')->options(fn () => Service::query()->orderBy('sort')->get()->mapWithKeys(fn ($s) => [$s->id => $s->tr('title')]))->native(false),
                        Select::make('segment')->label('Tipo de cliente')->options(Work::SEGMENTS)->native(false),
                        Grid::make(2)->schema([
                            TextInput::make('duration.es')->label('Duración (ES)')->placeholder('12 días'),
                            TextInput::make('duration.pt')->label('Duração (PT)')->placeholder('12 dias'),
                            TextInput::make('materials.es')->label('Materiales (ES)')->placeholder('Sinteplast, andamio'),
                            TextInput::make('materials.pt')->label('Materiais (PT)'),
                        ]),
                    ]),
                    Section::make('SEO')->icon(Heroicon::OutlinedGlobeAlt)->schema([
                        Fields::translatable(fn (string $l) => [
                            TextInput::make("seo_title.{$l}")->label('Título SEO')->maxLength(70),
                            Textarea::make("seo_description.{$l}")->label('Descripción SEO')->rows(3)->maxLength(170),
                        ], 'work-seo'),
                    ])->collapsible()->collapsed(),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('cover_image')->label('')->disk('public')->imageHeight(56)->imageWidth(80)->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                TextColumn::make('title')->label('Obra')->formatStateUsing(fn ($record) => $record->tr('title'))
                    ->description(fn (Work $record) => $record->metaLine())->searchable(query: fn ($query, $search) => $query->where('title', 'like', "%{$search}%")->orWhere('client', 'like', "%{$search}%")),
                TextColumn::make('service.title')->label('Tipo')->formatStateUsing(fn ($record) => $record->service?->tr('title'))->badge()->color('gray'),
                TextColumn::make('surface_m2')->label('m²')->numeric()->toggleable(),
                ToggleColumn::make('is_featured')->label('Destacada'),
                ToggleColumn::make('is_published')->label('Publicada'),
            ])
            ->filters([
                SelectFilter::make('service_id')->label('Tipo de obra')->relationship('service', 'key')
                    ->getOptionLabelFromRecordUsing(fn (Service $s) => $s->tr('title')),
                SelectFilter::make('segment')->label('Tipo de cliente')->options(Work::SEGMENTS),
                SelectFilter::make('country')->label('País')->options(['Argentina' => 'Argentina', 'Brasil' => 'Brasil']),
                TernaryFilter::make('is_published')->label('Publicada'),
            ])
            ->recordActions([
                Action::make('view')->label('Ver')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Work $record) => $record->url())->openUrlInNewTab()->visible(fn (Work $record) => $record->is_published),
                EditAction::make(),
                ReplicateAction::make()->label('Duplicar')
                    ->beforeReplicaSaved(function (Work $replica) {
                        $replica->slug = $replica->slug . '-copia-' . Str::lower(Str::random(4));
                        $replica->is_published = false;
                        $replica->is_featured = false;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->emptyStateHeading('Todavía no hay obras')
            ->emptyStateDescription('El brief pide 6 a 10 casos: 3 de grandes empresas, 3 de PyMEs, 2 espectaculares y 2 de capacidad técnica.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorks::route('/'),
            'create' => CreateWork::route('/create'),
            'edit' => EditWork::route('/{record}/edit'),
        ];
    }
}
