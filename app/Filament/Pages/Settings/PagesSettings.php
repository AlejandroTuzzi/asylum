<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Fields;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class PagesSettings extends SettingsPage
{
    protected static array $groups = ['works', 'brands', 'process', 'about', 'meeting', 'legal'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Textos de las páginas';

    protected static ?string $title = 'Textos de las páginas';

    protected static ?string $slug = 'paginas';

    protected static ?int $navigationSort = 3;

    public function getSubheading(): ?string
    {
        return 'Cada pestaña es una página del sitio. Los listados (pasos, motivos, «qué incluye») se reordenan arrastrando.';
    }

    /** Lista simple de textos traducibles, reordenable. */
    protected static function textList(string $name, string $label, string $add = 'Agregar'): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('text.es')->label('Español')->required(),
                    TextInput::make('text.pt')->label('Português'),
                ]),
            ])
            ->itemLabel(fn (array $state) => $state['text']['es'] ?? null)
            ->reorderableWithDragAndDrop()
            ->collapsible()
            ->collapsed()
            ->addActionLabel($add);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('pages-tabs')->persistTabInQueryString()->tabs([

                Tab::make('Obras y galería')->icon(Heroicon::OutlinedPhoto)->schema([
                    Fields::translatable(fn ($l) => [
                        TextInput::make("works.title.{$l}")->label('Título (H1)')->placeholder('Obras'),
                        Textarea::make("works.intro.{$l}")->label('Bajada')->rows(2),
                        TextInput::make("works.closing_title.{$l}")->label('Cierre del listado')->placeholder('¿Tu espacio puede ser la próxima?'),
                        TextInput::make("works.case_closing.{$l}")->label('Cierre de cada obra')->placeholder('¿Querés una obra así?'),
                        TextInput::make("works.gallery_title.{$l}")->label('Título de la galería'),
                        Textarea::make("works.gallery_intro.{$l}")->label('Bajada de la galería')->rows(2),
                    ], 'works'),
                ]),

                Tab::make('Murales para marcas')->icon(Heroicon::OutlinedBuildingStorefront)->schema([
                    Section::make('Encabezado')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("brands.title.{$l}")->label('Título (H1)'),
                            Textarea::make("brands.intro.{$l}")->label('Bajada')->rows(2),
                        ], 'brands-head'),
                    ])->description('Los cuatro servicios se editan en Contenido › Servicios.'),
                    Section::make('Qué incluye siempre')->schema([
                        Fields::translatable(fn ($l) => [TextInput::make("brands.includes_title.{$l}")->label('Título')], 'brands-inc'),
                        self::textList('brands.includes', 'Ítems (con tilde)', 'Agregar ítem'),
                    ])->collapsible(),
                    Section::make('Materiales y durabilidad')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("brands.materials_title.{$l}")->label('Título'),
                            Textarea::make("brands.materials.{$l}")->label('Texto')->rows(3),
                        ], 'brands-mat'),
                    ])->collapsible(),
                    Section::make('Por qué Asylum')->schema([
                        Fields::translatable(fn ($l) => [TextInput::make("brands.reasons_title.{$l}")->label('Título')], 'brands-why'),
                        Repeater::make('brands.reasons')->label('Tarjetas')->schema([
                            Select::make('icon')->label('Ícono')->options(HomeSettings::ICONS),
                            Fields::translatable(fn ($l) => [
                                TextInput::make("title.{$l}")->label('Título')->required($l === 'es'),
                                Textarea::make("text.{$l}")->label('Texto')->rows(2),
                            ], 'reason'),
                        ])->itemLabel(fn (array $state) => $state['title']['es'] ?? null)
                            ->reorderableWithDragAndDrop()->collapsible()->collapsed()->addActionLabel('Agregar motivo'),
                    ])->collapsible(),
                    Section::make('Pago, contrato y cierre')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("brands.payment_title.{$l}")->label('Título de pago')->placeholder('Pago y contrato'),
                            Textarea::make("brands.payment.{$l}")->label('Texto de pago y contrato')->rows(3),
                            TextInput::make("brands.closing_title.{$l}")->label('Cierre'),
                        ], 'brands-pay'),
                    ])->collapsible(),
                ]),

                Tab::make('Cómo trabajamos')->icon(Heroicon::OutlinedClipboardDocumentCheck)->schema([
                    Section::make('Encabezado')->schema([
                        Fields::translatable(fn ($l) => [
                            TextInput::make("process.title.{$l}")->label('Título (H1)'),
                            Textarea::make("process.intro.{$l}")->label('Bajada')->rows(3),
                        ], 'process-head'),
                    ]),
                    Section::make('Pasos (también se usan en Inicio)')->schema([
                        Repeater::make('process.steps')->hiddenLabel()->schema([
                            Fields::image('image', 'process')->label('Foto del paso'),
                            Fields::translatable(fn ($l) => [
                                TextInput::make("title.{$l}")->label('Título')->required($l === 'es'),
                                Textarea::make("text.{$l}")->label('Texto')->rows(4),
                            ], 'step'),
                        ])->itemLabel(fn (array $state) => $state['title']['es'] ?? null)
                            ->reorderableWithDragAndDrop()->collapsible()->collapsed()->maxItems(6)->addActionLabel('Agregar paso'),
                    ]),
                    Section::make('Nota, tiempos y pago')->schema([
                        Fields::translatable(fn ($l) => [
                            Textarea::make("process.note.{$l}")->label('Nota bajo el paso 1')->rows(2),
                            TextInput::make("process.times_title.{$l}")->label('Título de tiempos')->placeholder('Tiempos típicos'),
                            TextInput::make("process.payment_title.{$l}")->label('Título de pago'),
                            Textarea::make("process.payment.{$l}")->label('Pago y contrato')->rows(2),
                            TextInput::make("process.closing_title.{$l}")->label('Cierre')->placeholder('¿Listo para empezar?'),
                        ], 'process-note'),
                        Repeater::make('process.times')->label('Tiempos típicos')->schema([
                            Grid::make(4)->schema([
                                TextInput::make('label.es')->label('Tipo (ES)')->required(),
                                TextInput::make('label.pt')->label('Tipo (PT)'),
                                TextInput::make('value.es')->label('Tiempo (ES)')->required(),
                                TextInput::make('value.pt')->label('Tempo (PT)'),
                            ]),
                        ])->reorderableWithDragAndDrop()->addActionLabel('Agregar fila'),
                    ])->collapsible(),
                ]),

                Tab::make('Sobre Asylum')->icon(Heroicon::OutlinedUser)->schema([
                    Fields::image('about.portrait', 'lucas')->label('Retrato de Lucas'),
                    Fields::translatable(fn ($l) => [
                        TextInput::make("about.title.{$l}")->label('Título (H1)'),
                        RichEditor::make("about.story.{$l}")->label('Historia (primera persona)')
                            ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3', 'blockquote', 'bulletList'], ['undo', 'redo']]),
                        TextInput::make("about.collaborators_title.{$l}")->label('Título: artistas que suman')->placeholder('Artistas que suman a las obras'),
                        Textarea::make("about.collaborators.{$l}")->label('Texto: artistas que suman')->rows(2),
                        TextInput::make("about.press_title.{$l}")->label('Título de prensa'),
                        TextInput::make("about.clients_title.{$l}")->label('Título de clientes'),
                        TextInput::make("about.social_title.{$l}")->label('Título de impacto social'),
                        TextInput::make("about.closing_title.{$l}")->label('Cierre'),
                    ], 'about'),
                ]),

                Tab::make('Reunión estratégica')->icon(Heroicon::OutlinedCalendarDays)->schema([
                    Fields::translatable(fn ($l) => [
                        TextInput::make("meeting.title.{$l}")->label('Título (H1)'),
                        Textarea::make("meeting.intro.{$l}")->label('Bajada')->rows(2),
                        TextInput::make("meeting.happens_title.{$l}")->label('Título: qué pasa en la reunión'),
                        TextInput::make("meeting.bring_title.{$l}")->label('Título: qué conviene tener a mano'),
                        TextInput::make("meeting.calendar_title.{$l}")->label('Título del calendario')->placeholder('Elegí día y horario'),
                        Textarea::make("meeting.calendar_note.{$l}")->label('Nota bajo el calendario')->rows(2)
                            ->helperText('El brief indica que este es el único lugar donde puede aparecer el valor simbólico de la reunión (lo carga Lucas en Calendly).'),
                        TextInput::make("meeting.whatsapp_title.{$l}")->label('Texto de WhatsApp')->placeholder('¿Preferís escribirnos?'),
                        TextInput::make("meeting.form_title.{$l}")->label('Título del formulario')->placeholder('Contanos tu proyecto'),
                        Textarea::make("meeting.form_intro.{$l}")->label('Texto del formulario')->rows(2),
                        TextInput::make("meeting.confirmation.{$l}")->label('Mensaje de confirmación')
                            ->helperText('Usá :name para el nombre de la persona.'),
                    ], 'meeting'),
                    self::textList('meeting.happens', 'Qué pasa en la reunión'),
                    self::textList('meeting.bring', 'Qué conviene tener a mano'),
                ]),

                Tab::make('Privacidad y 404')->icon(Heroicon::OutlinedKey)->schema([
                    Fields::translatable(fn ($l) => [
                        RichEditor::make("legal.privacy.{$l}")->label('Política de privacidad'),
                        TextInput::make("legal.notfound_title.{$l}")->label('Título de la página 404')->placeholder('Esta pared todavía está en blanco.'),
                        TextInput::make("legal.notfound_text.{$l}")->label('Texto de la página 404'),
                    ], 'legal'),
                ]),
            ])->columnSpanFull(),
        ]);
    }
}
