<?php

namespace App\Filament\Resources\Articles;

use App\Filament\Pages\Settings\AiSettings;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Support\Fields;
use App\Models\Article;
use App\Models\Work;
use App\Support\Ai\ContentAssistant;
use App\Support\Ai\OpenAi;
use App\Support\SeoAnalyzer;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Js;
use Illuminate\Support\Str;
use Throwable;
use UnitEnum;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Contenido';

    protected static ?string $modelLabel = 'artículo';

    protected static ?string $pluralModelLabel = 'novedades';

    protected static ?string $navigationLabel = 'Novedades (blog)';

    protected static ?string $slug = 'novedades';

    protected static ?int $navigationSort = 3;

    public const AUDIENCES = [
        'Grandes empresas y marcas (gastronomía, hoteles, inmobiliarias, constructoras, shoppings, bancos, instituciones, estudios de arquitectura)' => 'Grandes empresas y marcas',
        'PyMEs (restaurantes, cafeterías, bares, gimnasios, locales, clínicas, oficinas, concesionarias)' => 'PyMEs',
        'Empresas grandes y PyMEs que quieren mejorar la experiencia de sus clientes' => 'Grandes empresas y PyMEs',
        'Particulares con casas, habitaciones y espacios privados' => 'Particulares',
    ];

    /** Notifica y corta si la IA no está configurada. */
    protected static function ensureAi(): bool
    {
        if (OpenAi::isConfigured()) {
            return true;
        }

        Notification::make()
            ->title('Falta conectar ChatGPT')
            ->body('Cargá la clave de la API en Ajustes › Inteligencia artificial.')
            ->actions([Action::make('go')->label('Ir a ajustes')->url(AiSettings::getUrl())])
            ->warning()
            ->send();

        return false;
    }

    protected static function fillArticle(Set $set, Get $get, array $a, string $l): void
    {
        $set("title.{$l}", $a['title']);
        $set("slug.{$l}", $a['slug']);
        $set("excerpt.{$l}", $a['excerpt']);
        $set("body.{$l}", $a['body']);
        $set("meta_title.{$l}", $a['meta_title']);
        $set("meta_description.{$l}", $a['meta_description']);

        if ($l === 'es' || blank($get('focus_keyword'))) {
            $set('focus_keyword', $a['focus_keyword']);
            $set('keywords', $a['keywords']);
            $set('hashtags', $a['hashtags']);
        }

        $set('ai_assisted', true);
    }

    protected static function aiActions(): Actions
    {
        return Actions::make([
            Action::make('aiWrite')
                ->label('Escribir con IA')
                ->icon(Heroicon::OutlinedSparkles)
                ->color('primary')
                ->modalHeading('Escribir un artículo con IA')
                ->modalDescription('La IA sigue la voz de marca del brief y no inventa cifras: si falta un dato, deja [DATO A CONFIRMAR]. Revisá siempre antes de publicar.')
                ->modalSubmitActionLabel('Generar artículo')
                ->modalWidth('2xl')
                ->schema([
                    Textarea::make('topic')->label('¿Sobre qué querés escribir?')->required()->rows(3)
                        ->placeholder('Ej: Cómo un photo point puede hacer que los clientes de un restaurante compartan tu marca en redes'),
                    Grid::make(2)->schema([
                        TextInput::make('keyword')->label('Palabra clave principal (opcional)')->placeholder('murales para restaurantes en Córdoba'),
                        Select::make('audience')->label('Público')->options(self::AUDIENCES)->default(array_key_first(self::AUDIENCES))->native(false),
                        Select::make('length')->label('Extensión')->options(['corto' => 'Corto (450–600 palabras)', 'medio' => 'Medio (800–1000)', 'largo' => 'Largo (1200–1500)'])->default('medio')->native(false),
                        Select::make('languages')->label('Idiomas')->options(['es' => 'Solo español', 'both' => 'Español + portugués', 'pt' => 'Solo portugués'])->default('both')->native(false),
                    ]),
                    Select::make('work_id')->label('Basarlo en una obra (usa sus datos reales)')->options(fn () => Work::query()->orderBy('sort')->get()->mapWithKeys(fn ($w) => [$w->id => $w->tr('title') . ' — ' . $w->client]))->searchable()->native(false),
                    Textarea::make('notes')->label('Datos o notas del equipo (opcional)')->rows(2)->placeholder('Cliente, m², días, una frase del cliente…'),
                ])
                ->action(function (array $data, Set $set, Get $get) {
                    if (! self::ensureAi()) {
                        return;
                    }

                    try {
                        $assistant = app(ContentAssistant::class);
                        $notes = $data['notes'] ?? null;

                        if ($work = Work::find($data['work_id'] ?? null)) {
                            $set('work_id', $work->id);
                            $notes = trim($notes . "\nObra: " . $work->tr('title') . ' · ' . $work->metaLine()
                                . ($work->surface_m2 ? " · {$work->surface_m2} m²" : '')
                                . "\nDesafío: " . $work->tr('challenge') . "\nIdea: " . $work->tr('idea')
                                . "\nProceso: " . $work->tr('process') . "\nResultado: " . $work->tr('result'));
                        }

                        $first = $data['languages'] === 'pt' ? 'pt' : 'es';
                        $article = $assistant->article($data['topic'], $data['keyword'] ?? null, $data['audience'], $data['length'], $first, $notes);
                        self::fillArticle($set, $get, $article, $first);

                        if ($data['languages'] === 'both') {
                            $pt = $assistant->translate([
                                'title' => $article['title'], 'slug' => $article['slug'], 'excerpt' => $article['excerpt'],
                                'body' => $article['body'], 'meta_title' => $article['meta_title'], 'meta_description' => $article['meta_description'],
                            ]);
                            foreach ($pt as $field => $value) {
                                $set("{$field}.pt", $field === 'slug' ? Str::slug($value) : $value);
                            }
                        }

                        Notification::make()->title('Artículo generado')->body('Revisalo, sumá una foto de portada y publicalo.')->success()->send();
                    } catch (Throwable $e) {
                        Notification::make()->title('No se pudo generar')->body($e->getMessage())->danger()->send();
                    }
                }),

            Action::make('aiSeo')
                ->label('Sugerir hashtags y palabras clave')
                ->icon(Heroicon::OutlinedHashtag)
                ->color('gray')
                ->action(function (Set $set, Get $get) {
                    if (! self::ensureAi()) {
                        return;
                    }
                    $l = filled($get('body.es')) ? 'es' : 'pt';
                    if (blank($get("body.{$l}"))) {
                        Notification::make()->title('Primero escribí el artículo')->warning()->send();

                        return;
                    }

                    try {
                        $seo = app(ContentAssistant::class)->seo((string) $get("title.{$l}"), (string) $get("body.{$l}"), $l, $get('focus_keyword'));
                        $set('focus_keyword', $get('focus_keyword') ?: $seo['focus_keyword']);
                        $set('keywords', array_values(array_unique([...($get('keywords') ?? []), ...$seo['keywords']])));
                        $set('hashtags', array_values(array_unique([...($get('hashtags') ?? []), ...$seo['hashtags']])));
                        if (blank($get("meta_title.{$l}"))) {
                            $set("meta_title.{$l}", $seo['meta_title']);
                        }
                        if (blank($get("meta_description.{$l}"))) {
                            $set("meta_description.{$l}", $seo['meta_description']);
                        }

                        Notification::make()
                            ->title('Sugerencias agregadas')
                            ->body(new HtmlString('<strong>Ideas para mejorar el texto:</strong><br>• ' . implode('<br>• ', array_map('e', $seo['tips']))))
                            ->success()->persistent()->send();
                    } catch (Throwable $e) {
                        Notification::make()->title('No se pudo analizar')->body($e->getMessage())->danger()->send();
                    }
                }),

            Action::make('aiTranslate')
                ->label('Traducir al portugués')
                ->icon(Heroicon::OutlinedLanguage)
                ->color('gray')
                ->requiresConfirmation(fn (Get $get) => filled($get('body.pt')))
                ->modalDescription('Ya hay texto en portugués: se va a reemplazar.')
                ->action(function (Set $set, Get $get) {
                    if (! self::ensureAi()) {
                        return;
                    }
                    if (blank($get('title.es'))) {
                        Notification::make()->title('Primero completá el español')->warning()->send();

                        return;
                    }

                    try {
                        $fields = [];
                        foreach (['title', 'slug', 'excerpt', 'body', 'meta_title', 'meta_description'] as $f) {
                            $fields[$f] = (string) $get("{$f}.es");
                        }
                        foreach (app(ContentAssistant::class)->translate($fields) as $field => $value) {
                            $set("{$field}.pt", $field === 'slug' ? Str::slug($value) : $value);
                        }
                        Notification::make()->title('Traducción lista')->body('El brief pide que una persona nativa de Brasil la revise antes de publicar.')->success()->send();
                    } catch (Throwable $e) {
                        Notification::make()->title('No se pudo traducir')->body($e->getMessage())->danger()->send();
                    }
                }),
        ])->key('ai-actions');
    }

    protected static function seoPanel(): Text
    {
        return Text::make(function (Get $get) {
            $l = filled($get('title.es')) ? 'es' : 'pt';
            $r = SeoAnalyzer::analyze(
                $get("title.{$l}"), $get("meta_title.{$l}"), $get("meta_description.{$l}"),
                $get("body.{$l}"), $get('focus_keyword'), $get("slug.{$l}"),
            );
            $color = $r['score'] >= 80 ? '#16a34a' : ($r['score'] >= 50 ? '#d97706' : '#dc2626');
            $items = collect($r['checks'])->map(fn ($c) => '<li style="display:flex;gap:.5rem;align-items:flex-start;margin:.2rem 0"><span>' . ($c['ok'] ? '✅' : '⚪') . '</span><span>' . e($c['label']) . '</span></li>')->implode('');

            return new HtmlString(
                "<div style='display:flex;align-items:center;gap:.75rem;margin-bottom:.5rem'><span style='font-size:1.75rem;font-weight:700;color:{$color}'>{$r['score']}</span><span style='opacity:.7'>/ 100 · puntaje SEO (" . strtoupper($l) . ')</span></div>'
                . "<ul style='font-size:.8rem;line-height:1.3'>{$items}</ul>"
            );
        });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->schema([
                Group::make()->columnSpan(2)->schema([
                    Section::make('Asistente de IA')
                        ->description('Escribí con ChatGPT, pedí hashtags y palabras clave para posicionar rápido, o traducí al portugués.')
                        ->icon(Heroicon::OutlinedSparkles)
                        ->schema([self::aiActions(), Hidden::make('ai_assisted')->default(false)->dehydrateStateUsing(fn ($state) => (bool) $state)]),

                    Section::make('Contenido')->schema([
                        Fields::translatable(fn (string $l) => [
                            TextInput::make("title.{$l}")->label('Título')->required($l === 'es')->live(onBlur: true)
                                ->afterStateUpdated(function (?string $state, Set $set, Get $get) use ($l) {
                                    if (blank($get("slug.{$l}"))) {
                                        $set("slug.{$l}", Str::slug((string) $state));
                                    }
                                }),
                            TextInput::make("slug.{$l}")->label('URL')->prefix($l === 'pt' ? '/pt/novidades/' : '/novedades/')->live(onBlur: true)
                                ->rule('nullable')->rule('alpha_dash'),
                            Textarea::make("excerpt.{$l}")->label('Resumen')->rows(2)->helperText('Se ve en el listado y al compartir.'),
                            RichEditor::make("body.{$l}")->label('Texto')->live(onBlur: true)
                                ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('articles')->fileAttachmentsVisibility('public')
                                ->extraInputAttributes(['style' => 'min-height: 24rem']),
                            TextInput::make("meta_title.{$l}")->label('Título SEO')->maxLength(70)->live(onBlur: true)
                                ->helperText('Hasta ~60 caracteres. Si queda vacío se usa el título.'),
                            Textarea::make("meta_description.{$l}")->label('Meta descripción')->rows(2)->maxLength(170)->live(onBlur: true)
                                ->helperText('120 a 155 caracteres, con la palabra clave y una invitación.'),
                        ], 'article'),
                    ]),
                ]),

                Group::make()->columnSpan(1)->schema([
                    Section::make('Publicación')->icon(Heroicon::OutlinedEye)->schema([
                        ToggleButtons::make('status')->hiddenLabel()->options(['draft' => 'Borrador', 'published' => 'Publicado'])
                            ->colors(['draft' => 'gray', 'published' => 'success'])
                            ->icons(['draft' => Heroicon::OutlinedPencil, 'published' => Heroicon::OutlinedCheckCircle])
                            ->default('draft')->inline()->grouped(),
                        DateTimePicker::make('published_at')->label('Fecha de publicación')->native(false)->seconds(false)
                            ->helperText('Si ponés una fecha futura, se publica sola ese día.'),
                        Fields::image('cover_image', 'articles')->label('Foto de portada'),
                        Select::make('work_id')->label('Obra relacionada')->options(fn () => Work::query()->orderBy('sort')->get()->mapWithKeys(fn ($w) => [$w->id => $w->tr('title')]))->searchable()->native(false),
                    ]),
                    Section::make('SEO')->icon(Heroicon::OutlinedGlobeAlt)->schema([
                        TextInput::make('focus_keyword')->label('Palabra clave principal')->live(onBlur: true),
                        TagsInput::make('keywords')->label('Palabras clave secundarias')->placeholder('Agregar y Enter')->reorderable(),
                        TagsInput::make('hashtags')->label('Hashtags')->prefix('#')->placeholder('Agregar y Enter')->reorderable()
                            ->helperText('Se muestran al pie del artículo y sirven para Instagram.'),
                        Actions::make([
                            Action::make('copyHashtags')->label('Copiar hashtags')->icon(Heroicon::OutlinedClipboardDocument)->color('gray')->size('sm')
                                ->alpineClickHandler(fn (Get $get) => 'navigator.clipboard.writeText(' . Js::from(collect($get('hashtags') ?? [])->map(fn ($h) => '#' . ltrim($h, '#'))->implode(' ')) . '); $tooltip(\'¡Copiados!\')'),
                        ]),
                        self::seoPanel(),
                    ]),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->label('')->disk('public')->imageHeight(48)->imageWidth(72)->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                TextColumn::make('title')->label('Título')->formatStateUsing(fn (Article $record) => $record->tr('title', 'es') ?: $record->tr('title', 'pt'))
                    ->description(fn (Article $record) => Str::limit((string) $record->tr('excerpt'), 90))->wrap()
                    ->searchable(query: fn ($query, $search) => $query->where('title', 'like', "%{$search}%")),
                TextColumn::make('languages')->label('Idiomas')->state(fn (Article $record) => collect(['es', 'pt'])->filter(fn ($l) => $record->hasLocale('title', $l))->map(fn ($l) => strtoupper($l))->all())->badge()->color('gray'),
                TextColumn::make('status')->label('Estado')->badge()
                    ->formatStateUsing(fn (Article $record) => $record->isPublished() ? 'Publicado' : ($record->status === 'published' ? 'Programado' : 'Borrador'))
                    ->color(fn (Article $record) => $record->isPublished() ? 'success' : ($record->status === 'published' ? 'info' : 'gray')),
                TextColumn::make('published_at')->label('Fecha')->date('d/m/Y')->sortable(),
                IconColumn::make('ai_assisted')->label('IA')->boolean()->trueIcon(Heroicon::OutlinedSparkles)->falseIcon(null)->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->options(['draft' => 'Borrador', 'published' => 'Publicado']),
            ])
            ->recordActions([
                Action::make('view')->label('Ver')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Article $record) => $record->url('es') ?? $record->url('pt'))->openUrlInNewTab()->visible(fn (Article $record) => $record->isPublished()),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading('Todavía no hay novedades')
            ->emptyStateDescription('Creá el primer artículo; el asistente de IA puede escribirlo por vos.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }
}
