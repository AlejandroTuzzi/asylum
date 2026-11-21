<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Fields;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class HomeSettings extends SettingsPage
{
    protected static array $groups = ['home'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Inicio: secciones y textos';

    protected static ?string $title = 'Inicio';

    protected static ?string $slug = 'inicio';

    protected static ?int $navigationSort = 2;

    public const SECTIONS = [
        'trust' => '2 · Franja de confianza (logos)',
        'benefits' => '3 · Tres beneficios',
        'services' => '4 · ¿Qué necesita tu espacio? (servicios)',
        'process' => '5 · Cómo trabajamos (4 pasos)',
        'works' => '6 · Obras destacadas',
        'stats' => '7 · Cifras',
        'lucas' => '8 · Lucas',
        'press' => '9 · Prensa',
        'testimonials' => '10 · Testimonios (se oculta solo si no hay)',
        'news' => 'Novedades (últimos artículos)',
        'closing' => '11 · Cierre: Contanos qué querés lograr',
    ];

    public const ICONS = [
        'connect' => 'Conexión (corazón)',
        'camera' => 'Cámara / compartir',
        'transform' => 'Transformación (pincel)',
        'strategy' => 'Estrategia (brújula)',
        'measure' => 'A medida (regla)',
        'business' => 'Negocio (gráfico)',
        'globe' => 'Experiencia (mundo)',
        'team' => 'Equipo / escala',
        'video' => 'Video / contenido',
        'shield' => 'Seguridad / confianza',
        'spark' => 'Chispa / idea',
    ];

    public function getSubheading(): ?string
    {
        return 'Ordená las secciones arrastrándolas, prendé o apagá las que quieras y editá sus textos en español y portugués.';
    }

    protected function prepareForFill(string $group, array $values): array
    {
        // Asegura que existan todas las secciones (por si se agregan nuevas en el futuro).
        $sections = collect($values['sections'] ?? [])->keyBy('key');
        foreach (array_keys(self::SECTIONS) as $key) {
            if (! $sections->has($key)) {
                $sections->put($key, ['key' => $key, 'enabled' => true]);
            }
        }
        $values['sections'] = $sections->filter(fn ($s) => isset(self::SECTIONS[$s['key']]))->values()->all();

        return $values;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('home-tabs')->persistTabInQueryString()->tabs([
                Tab::make('Orden de secciones')->icon(Heroicon::OutlinedSquares2x2)->schema([
                    Repeater::make('home.sections')
                        ->hiddenLabel()
                        ->schema([
                            Hidden::make('key'),
                            Toggle::make('enabled')->label('Visible')->inline(),
                        ])
                        ->itemLabel(fn (array $state) => self::SECTIONS[$state['key'] ?? ''] ?? 'Sección')
                        ->addable(false)
                        ->deletable(false)
                        ->reorderableWithDragAndDrop()
                        ->helperText('La portada (1) siempre va primero. Arrastrá las demás para cambiar el orden.'),
                ]),

                Tab::make('Confianza y beneficios')->icon(Heroicon::OutlinedStar)->schema([
                    Section::make('2 · Franja de confianza')->description('Los logos se cargan en Contenido › Clientes (marcá «Mostrar en la franja»).')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("home.trust_eyebrow.{$l}")->label('Sello')->placeholder('Desde 2019 · Lucas, más de 12 años pintando'),
                            TextInput::make("home.trust_intro.{$l}")->label('Texto antes de los logos')->placeholder('Trabajamos con'),
                        ], 'trust'),
                    ]),
                    Section::make('3 · Tres beneficios')->schema([
                        Repeater::make('home.benefits')->hiddenLabel()->schema([
                            Select::make('icon')->label('Ícono')->options(self::ICONS)->default('spark'),
                            Fields::translatable(fn ($l) => [
                                TextInput::make("title.{$l}")->label('Título')->required($l === 'es'),
                                Textarea::make("text.{$l}")->label('Texto')->rows(2),
                            ], 'benefit'),
                        ])->itemLabel(fn (array $state) => $state['title']['es'] ?? 'Beneficio')
                            ->reorderableWithDragAndDrop()->collapsible()->maxItems(6)->addActionLabel('Agregar beneficio'),
                    ]),
                ]),

                Tab::make('Servicios, proceso y obras')->icon(Heroicon::OutlinedPaintBrush)->schema([
                    Section::make('4 · ¿Qué necesita tu espacio?')->description('Las tarjetas salen de Contenido › Servicios.')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("home.services_title.{$l}")->label('Título'),
                        ], 'services'),
                    ]),
                    Section::make('5 · Cómo trabajamos')->description('Los cuatro pasos se editan en Páginas › Cómo trabajamos.')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("home.process_title.{$l}")->label('Título'),
                            Textarea::make("home.process_text.{$l}")->label('Texto')->rows(3),
                            TextInput::make("home.process_link.{$l}")->label('Texto del enlace')->placeholder('Ver cómo trabajamos'),
                        ], 'process'),
                    ]),
                    Section::make('6 · Obras destacadas')->description('Se muestran las obras marcadas como «Destacada» en Contenido › Obras.')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("home.works_title.{$l}")->label('Título'),
                            TextInput::make("home.works_link.{$l}")->label('Texto del enlace')->placeholder('Ver todas las obras'),
                        ], 'works'),
                        TextInput::make('home.works_count')->label('Cantidad de obras')->numeric()->minValue(3)->maxValue(12)->default(6),
                    ]),
                ]),

                Tab::make('Cifras y Lucas')->icon(Heroicon::OutlinedChartBar)->schema([
                    Section::make('7 · Cifras')->description('Solo cifras confirmadas por Lucas (el brief marca 340 murales y 3.000 m² como a chequear).')->schema([
                        Repeater::make('home.stats')->hiddenLabel()->schema([
                            Grid::make(3)->schema([
                                TextInput::make('value')->label('Número')->placeholder('+340')->required(),
                                TextInput::make('label.es')->label('Texto (ES)')->placeholder('murales'),
                                TextInput::make('label.pt')->label('Texto (PT)')->placeholder('murais'),
                            ]),
                        ])->itemLabel(fn (array $state) => trim(($state['value'] ?? '') . ' ' . ($state['label']['es'] ?? '')))
                            ->reorderableWithDragAndDrop()->collapsible()->maxItems(6)->addActionLabel('Agregar cifra'),
                        Toggle::make('home.stats_confirmed')->label('Lucas confirmó estas cifras')
                            ->helperText('Marcalo cuando estén chequeadas: se tilda en «Pendientes para lanzar» del escritorio.'),
                    ]),
                    Section::make('8 · Lucas')->schema([
                        Fields::image('home.lucas_image', 'lucas')->label('Foto de Lucas'),
                        Fields::translatable(fn ($l) => [
                            TextInput::make("home.lucas_title.{$l}")->label('Título'),
                            Textarea::make("home.lucas_text.{$l}")->label('Texto (primera persona)')->rows(5),
                            TextInput::make("home.lucas_link.{$l}")->label('Texto del enlace')->placeholder('Conocé a Lucas'),
                        ], 'lucas'),
                    ]),
                ]),

                Tab::make('Prensa, testimonios y novedades')->icon(Heroicon::OutlinedNewspaper)->schema([
                    Fields::translatable(fn ($l) => [
                        TextInput::make("home.press_title.{$l}")->label('9 · Título de prensa')->placeholder('Hablaron de nosotros'),
                        TextInput::make("home.testimonials_title.{$l}")->label('10 · Título de testimonios'),
                        TextInput::make("home.news_title.{$l}")->label('Título de novedades'),
                    ], 'press'),
                    TextInput::make('home.news_count')->label('Cantidad de novedades')->numeric()->minValue(2)->maxValue(6)->default(3),
                ]),

                Tab::make('Cierre')->icon(Heroicon::OutlinedCalendarDays)->schema([
                    Fields::image('home.closing_image', 'home')->label('Foto de fondo (una obra)'),
                    Fields::translatable(fn ($l) => [
                        TextInput::make("home.closing_title.{$l}")->label('Título'),
                        Textarea::make("home.closing_text.{$l}")->label('Texto')->rows(2),
                    ], 'closing'),
                ]),
            ])->columnSpanFull(),
        ]);
    }
}
