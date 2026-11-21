<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Fields;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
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

class GeneralSettings extends SettingsPage
{
    protected static array $groups = ['general', 'form'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Ajustes';

    protected static ?string $navigationLabel = 'Generales y contacto';

    protected static ?string $title = 'Ajustes generales';

    protected static ?string $slug = 'ajustes';

    protected static ?int $navigationSort = 1;

    protected static function optionList(string $name, string $label): Repeater
    {
        return Repeater::make($name)->label($label)->schema([
            Grid::make(2)->schema([
                TextInput::make('label.es')->label('Español')->required(),
                TextInput::make('label.pt')->label('Português'),
            ]),
        ])->itemLabel(fn (array $state) => $state['label']['es'] ?? null)
            ->reorderableWithDragAndDrop()->collapsible()->collapsed()->addActionLabel('Agregar opción');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('general-tabs')->persistTabInQueryString()->tabs([
                Tab::make('Marca')->icon(Heroicon::OutlinedSwatch)->schema([
                    Grid::make(3)->schema([
                        FileUpload::make('general.logo')->label('Logo (fondo claro)')->disk('public')->directory('brand')->visibility('public')
                            ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp'])->helperText('Ideal: SVG. Si no hay logo se usa el nombre en texto.'),
                        FileUpload::make('general.logo_light')->label('Logo (fondo oscuro)')->disk('public')->directory('brand')->visibility('public')
                            ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp'])->helperText('Se usa sobre la portada y el pie.'),
                        FileUpload::make('general.favicon')->label('Ícono del navegador')->disk('public')->directory('brand')->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/x-icon'])->helperText('PNG cuadrado de 512 px.'),
                    ]),
                    Fields::translatable(fn ($l) => [
                        TextInput::make("general.tagline.{$l}")->label('Descripción corta (pie de página)')->placeholder('Estudio de murales. Córdoba, Argentina y Brasil.'),
                    ], 'brand'),
                ]),

                Tab::make('Contacto y redes')->icon(Heroicon::OutlinedChatBubbleLeftRight)->schema([
                    Section::make('Contacto')->schema([
                        Grid::make(2)->schema([
                            TextInput::make('general.whatsapp')->label('WhatsApp (con código de país)')->tel()->placeholder('+54 9 351 000 0000')
                                ->helperText('Se usa en el botón flotante, el cierre y la página de reunión.'),
                            TextInput::make('general.email')->label('Email público')->email()->placeholder('hola@asylummurales.com'),
                            TextInput::make('general.notify_email')->label('Email que recibe las consultas')->email()
                                ->helperText('Cada consulta del formulario llega acá. Si está vacío, se usa el email público.'),
                            Toggle::make('general.floating_whatsapp')->label('Botón flotante de WhatsApp (solo celular)')->default(true)->inline(false),
                        ]),
                        Fields::translatable(fn ($l) => [
                            Textarea::make("general.whatsapp_message.{$l}")->label('Mensaje prellenado de WhatsApp')->rows(2),
                            TextInput::make("general.hours.{$l}")->label('Horario de atención')->placeholder('8 a 18 h'),
                            Textarea::make("general.service_area.{$l}")->label('Zona de servicio')->rows(2),
                        ], 'contact'),
                        TagsInput::make('general.cities')->label('Ciudades donde trabajan (para Google)')->placeholder('Agregar ciudad')
                            ->helperText('Las mismas que la ficha de Google Business. No se publica dirección postal (no hay taller fijo).'),
                    ]),
                    Section::make('Redes')->schema([
                        Grid::make(2)->schema([
                            TextInput::make('general.instagram')->label('Instagram')->url()->prefixIcon(Heroicon::OutlinedCamera),
                            TextInput::make('general.behance')->label('Behance')->url(),
                            TextInput::make('general.linkedin')->label('LinkedIn')->url(),
                            TextInput::make('general.facebook')->label('Facebook')->url(),
                            TextInput::make('general.youtube')->label('YouTube')->url(),
                            TextInput::make('general.tiktok')->label('TikTok')->url(),
                        ]),
                    ]),
                ]),

                Tab::make('Calendly')->icon(Heroicon::OutlinedCalendarDays)->schema([
                    TextInput::make('general.calendly_url')->label('Enlace del evento de Calendly')->url()
                        ->placeholder('https://calendly.com/asylummurales/reunion-estrategica')
                        ->helperText('Evento de 60 minutos, presencial en Córdoba o por videollamada. Se muestra embebido en la página de la reunión estratégica. Si está vacío, se muestra solo el formulario.'),
                    Grid::make(2)->schema([
                        TextInput::make('general.calendly_color')->label('Color de acento en Calendly (hex, sin #)')->placeholder('ff4d2e'),
                        Toggle::make('general.calendly_hide_details')->label('Ocultar detalles del evento en Calendly')->inline(false),
                    ]),
                ]),

                Tab::make('Formulario')->icon(Heroicon::OutlinedInboxArrowDown)->schema([
                    Toggle::make('form.show_budget')->label('Preguntar rango de presupuesto')->default(true)
                        ->helperText('El brief deja abierto si conviene preguntarlo («chequear si vale la pena»). Sirve para filtrar consultas sin publicar precios.'),
                    self::optionList('form.budget_ranges', 'Rangos de presupuesto'),
                    self::optionList('form.space_types', 'Tipos de espacio'),
                    self::optionList('form.deadlines', 'Plazos'),
                    self::optionList('form.sources', '¿Cómo nos conociste?'),
                ]),

                Tab::make('Analítica')->icon(Heroicon::OutlinedChartBar)->schema([
                    Grid::make(2)->schema([
                        TextInput::make('general.ga4_id')->label('Google Analytics 4 (ID de medición)')->placeholder('G-XXXXXXXXXX'),
                        TextInput::make('general.meta_pixel_id')->label('Meta Pixel (ID)')->placeholder('123456789012345'),
                    ]),
                    Toggle::make('general.cookie_banner')->label('Pedir consentimiento antes de medir (recomendado, LGPD Brasil)')->default(true),
                    Textarea::make('general.head_scripts')->label('Código extra en <head> (opcional)')->rows(3)
                        ->helperText('Para verificaciones u otras herramientas. Solo código de fuentes confiables.'),
                ]),
            ])->columnSpanFull(),
        ]);
    }
}
