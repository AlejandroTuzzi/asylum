<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Fields;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class HeroSettings extends SettingsPage
{
    protected static array $groups = ['hero'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Portada (video / slider)';

    protected static ?string $title = 'Portada del inicio';

    protected static ?string $slug = 'portada';

    protected static ?int $navigationSort = 1;

    public function getSubheading(): ?string
    {
        return 'Lo primero que ve quien entra: elegí video, slider de imágenes o una imagen fija, y si va el texto encima.';
    }

    public function form(Schema $schema): Schema
    {
        $mode = fn (Get $get) => $get('hero.mode');

        return $schema->components([
            Section::make('Qué se muestra arriba')
                ->icon(Heroicon::OutlinedFilm)
                ->schema([
                    ToggleButtons::make('hero.mode')
                        ->hiddenLabel()
                        ->options([
                            'video' => 'Video subido',
                            'youtube' => 'Video de YouTube / Vimeo',
                            'slider' => 'Slider de imágenes',
                            'image' => 'Imagen fija',
                        ])
                        ->icons([
                            'video' => Heroicon::OutlinedFilm,
                            'youtube' => Heroicon::OutlinedPlayCircle,
                            'slider' => Heroicon::OutlinedSquares2x2,
                            'image' => Heroicon::OutlinedPhoto,
                        ])
                        ->default('video')
                        ->inline()
                        ->live()
                        ->required(),

                    FileUpload::make('hero.video_file')
                        ->label('Video de portada (MP4 o WebM)')
                        ->disk('public')
                        ->directory('hero')
                        ->visibility('public')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                        ->maxSize(60 * 1024)
                        ->helperText('Recomendado por el brief: 10 a 15 segundos en loop, sin audio, Lucas pintando un muro grande. Ideal: 1920 px de ancho y menos de 15 MB.')
                        ->visible(fn (Get $get) => $mode($get) === 'video'),

                    Fields::videoUrl('hero.youtube_url')
                        ->label('Enlace del video')
                        ->helperText('Se reproduce de fondo, en loop y sin sonido. Para que cargue más rápido, preferí «Video subido».')
                        ->visible(fn (Get $get) => $mode($get) === 'youtube'),

                    Grid::make(2)->schema([
                        Fields::image('hero.video_poster', 'hero')
                            ->label('Imagen mientras carga el video')
                            ->helperText('Se ve un instante antes de que arranque el video.'),
                        Fields::image('hero.mobile_image', 'hero')
                            ->label('Foto para celular')
                            ->helperText('El brief pide, en celular, la FOTO de una obra terminada en lugar del video (carga más rápido).'),
                    ])->visible(fn (Get $get) => in_array($mode($get), ['video', 'youtube'], true)),

                    Toggle::make('hero.video_on_mobile')
                        ->label('Mostrar el video también en celular')
                        ->helperText('Desactivado = en celular se ve la foto (recomendado).')
                        ->visible(fn (Get $get) => in_array($mode($get), ['video', 'youtube'], true)),

                    Repeater::make('hero.slides')
                        ->label(fn (Get $get) => $mode($get) === 'image' ? 'Imagen' : 'Imágenes del slider')
                        ->schema([
                            Fields::image('image', 'hero')->hiddenLabel()->required(),
                            Grid::make(2)->schema([
                                TextInput::make('alt.es')->label('Descripción (ES)')->placeholder('Mural de Asylum en…'),
                                TextInput::make('alt.pt')->label('Descrição (PT)'),
                            ]),
                        ])
                        ->grid(3)
                        ->reorderableWithDragAndDrop()
                        ->collapsible()
                        ->maxItems(fn (Get $get) => $mode($get) === 'image' ? 1 : 10)
                        ->addActionLabel('Agregar imagen')
                        ->helperText('Arrastrá para cambiar el orden.')
                        ->visible(fn (Get $get) => in_array($mode($get), ['slider', 'image'], true)),

                    Grid::make(2)->schema([
                        TextInput::make('hero.slider_interval')->label('Segundos por imagen')->numeric()->minValue(2)->maxValue(20)->default(6),
                        Select::make('hero.slider_effect')->label('Transición')->options(['fade' => 'Fundido', 'slide' => 'Deslizar', 'zoom' => 'Fundido con zoom lento'])->default('zoom'),
                    ])->visible(fn (Get $get) => $mode($get) === 'slider'),
                ]),

            Section::make('Texto sobre la portada')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->schema([
                    Toggle::make('hero.show_text')
                        ->label('Mostrar texto sobre la portada')
                        ->default(true)
                        ->live(),

                    Fields::translatable(fn (string $l) => [
                        TextInput::make("hero.eyebrow.{$l}")->label('Sello (texto chico arriba)')->placeholder('Estudio de murales · Córdoba, Argentina y Brasil'),
                        Textarea::make("hero.title.{$l}")->label('Título (H1)')->rows(2)->required($l === 'es')
                            ->helperText($l === 'es' ? 'Opciones del brief: «Murales que hacen que tus clientes recuerden tu marca.» · «No vendemos paredes pintadas. Creamos lugares que tus clientes quieren recordar, fotografiar y compartir.» · «Arte que hace que tu marca se recuerde.»' : null),
                        Textarea::make("hero.subtitle.{$l}")->label('Subtítulo')->rows(3),
                        Grid::make(2)->schema([
                            TextInput::make("hero.primary_label.{$l}")->label('Botón principal (lleva a la reunión)'),
                            TextInput::make("hero.secondary_label.{$l}")->label('Botón secundario (lleva a Obras)'),
                        ]),
                    ], 'hero-text')->visible(fn (Get $get) => (bool) $get('hero.show_text')),

                    Grid::make(3)->schema([
                        Toggle::make('hero.show_buttons')->label('Mostrar botones')->default(true),
                        Select::make('hero.align')->label('Alineación')->options(['left' => 'Izquierda', 'center' => 'Centrado'])->default('left'),
                        TextInput::make('hero.overlay')->label('Oscurecer la imagen')->numeric()->minValue(0)->maxValue(90)->suffix('%')->default(45)
                            ->helperText('Sube el contraste del texto.'),
                    ])->visible(fn (Get $get) => (bool) $get('hero.show_text')),

                    Select::make('hero.height')->label('Alto de la portada')->options(['full' => 'Pantalla completa', 'large' => 'Grande (80 %)', 'medium' => 'Mediana (65 %)'])->default('full'),
                ]),
        ]);
    }
}
