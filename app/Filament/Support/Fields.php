<?php

namespace App\Filament\Support;

use App\Support\ImageOptimizer;
use App\Support\Video;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Componentes reutilizables del back office.
 */
class Fields
{
    /**
     * Pestañas Español / Português para campos traducibles.
     * El callback recibe el código de idioma y devuelve los campos («title.es», «title.pt»…).
     */
    public static function translatable(Closure $fields, ?string $id = null): Tabs
    {
        static $counter = 0;
        $id ??= 'lang' . (++$counter);

        return Tabs::make('Idiomas')
            ->key("tabs-{$id}")
            ->tabs([
                Tab::make('Español')->key("{$id}-es")->icon(Heroicon::OutlinedLanguage)->schema($fields('es')),
                Tab::make('Português (Brasil)')->key("{$id}-pt")->icon(Heroicon::OutlinedGlobeAmericas)->schema($fields('pt')),
            ])
            ->columnSpanFull();
    }

    /** Subida de imagen con recorte y optimización automática (WebP + variantes). */
    public static function image(string $name, string $directory = 'uploads'): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->imageEditor()
            ->imageEditorAspectRatioOptions([null, '16:9', '4:3', '1:1', '3:4', '9:16'])
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->maxSize(30 * 1024)
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/heic', 'image/heif', 'image/svg+xml', 'image/gif'])
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => app(ImageOptimizer::class)->store($file, $directory))
            ->helperText('Arrastrá la imagen acá. Se optimiza sola al guardar (WebP, máx. 2400 px, versiones para celular).');
    }

    /** Varias imágenes, reordenables arrastrando. */
    public static function images(string $name, string $directory = 'uploads'): FileUpload
    {
        return self::image($name, $directory)
            ->multiple()
            ->reorderable()
            ->appendFiles()
            ->panelLayout('grid')
            ->helperText('Podés soltar varias a la vez y reordenarlas arrastrando. Se optimizan solas al guardar.');
    }

    /** Enlace de YouTube (incluye Shorts) o Vimeo. */
    public static function videoUrl(string $name = 'video_url'): TextInput
    {
        return TextInput::make($name)
            ->label('Enlace del video')
            ->url()
            ->prefixIcon(Heroicon::OutlinedPlayCircle)
            ->placeholder('https://www.youtube.com/watch?v=…')
            ->helperText('YouTube (también Shorts) o Vimeo. Se reproduce sin cookies de seguimiento.')
            ->rule(fn () => function (string $attribute, $value, Closure $fail) {
                if (filled($value) && ! Video::isSupported($value)) {
                    $fail('El enlace tiene que ser de YouTube o Vimeo.');
                }
            });
    }

    public static function orientation(string $name = 'orientation'): ToggleButtons
    {
        return ToggleButtons::make($name)
            ->label('Orientación')
            ->options(['horizontal' => 'Horizontal', 'vertical' => 'Vertical'])
            ->icons(['horizontal' => Heroicon::OutlinedTv, 'vertical' => Heroicon::OutlinedDevicePhoneMobile])
            ->default('horizontal')
            ->inline()
            ->grouped();
    }
}
