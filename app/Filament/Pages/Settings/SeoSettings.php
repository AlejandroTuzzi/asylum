<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Fields;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SeoSettings extends SettingsPage
{
    protected static array $groups = ['seo'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static string|UnitEnum|null $navigationGroup = 'Ajustes';

    protected static ?string $navigationLabel = 'SEO y buscadores de IA';

    protected static ?string $title = 'SEO y buscadores de IA';

    protected static ?string $slug = 'seo';

    protected static ?int $navigationSort = 2;

    public const PAGES = [
        'home' => 'Inicio',
        'brands' => 'Murales para marcas',
        'works' => 'Obras',
        'gallery' => 'Galería',
        'process' => 'Cómo trabajamos',
        'about' => 'Sobre Asylum',
        'faq' => 'Preguntas frecuentes',
        'news' => 'Novedades',
        'meeting' => 'Reunión estratégica',
        'privacy' => 'Privacidad',
    ];

    public function getSubheading(): ?string
    {
        return 'Objetivo del brief: aparecer cuando alguien pregunte «¿quién hace murales profesionales para empresas en Córdoba?». El sitio ya genera sitemap, datos estructurados, hreflang y llms.txt.';
    }

    public function form(Schema $schema): Schema
    {
        $pages = [];
        foreach (self::PAGES as $key => $label) {
            $pages[] = Section::make($label)->schema([
                Fields::translatable(fn ($l) => [
                    TextInput::make("seo.pages.{$key}.title.{$l}")->label('Título (hasta ~60 caracteres)')->maxLength(70),
                    Textarea::make("seo.pages.{$key}.description.{$l}")->label('Descripción (hasta ~155 caracteres)')->rows(2)->maxLength(170),
                ], "seo-{$key}"),
            ])->collapsible()->collapsed();
        }

        return $schema->components([
            Section::make('Descripción canónica')
                ->description('Se copia igual en Sobre Asylum, Google Business, Instagram, Behance y LinkedIn, para que buscadores e IA lean siempre lo mismo. También alimenta /llms.txt y los datos estructurados.')
                ->schema([
                    Fields::translatable(fn ($l) => [
                        Textarea::make("seo.canonical.{$l}")->hiddenLabel()->rows(4),
                    ], 'canonical'),
                ]),
            Section::make('Imagen al compartir y verificación')->schema([
                Grid::make(2)->schema([
                    Fields::image('seo.og_image', 'seo')->label('Imagen al compartir en redes (1200 × 630)'),
                    Grid::make(1)->schema([
                        TextInput::make('seo.google_verification')->label('Google Search Console (código de verificación)'),
                        TextInput::make('seo.bing_verification')->label('Bing Webmaster (código de verificación)'),
                        Toggle::make('seo.indexable')->label('Permitir que Google indexe el sitio')->default(true)
                            ->helperText('Apagalo mientras el sitio esté en pruebas.'),
                    ]),
                ]),
            ]),
            Section::make('Títulos y descripciones por página')->schema($pages),
        ]);
    }
}
