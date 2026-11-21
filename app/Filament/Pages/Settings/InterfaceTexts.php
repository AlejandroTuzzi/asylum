<?php

namespace App\Filament\Pages\Settings;

use App\Support\UiStrings;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Todos los textos fijos del sitio (botones, etiquetas del formulario, menú, pie, avisos)
 * editables en español y portugués. Vacío = se usa el texto original.
 */
class InterfaceTexts extends SettingsPage
{
    protected static array $groups = ['ui'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected static string|UnitEnum|null $navigationGroup = 'Sitio web';

    protected static ?string $navigationLabel = 'Textos de la interfaz';

    protected static ?string $title = 'Textos de la interfaz';

    protected static ?string $slug = 'textos-interfaz';

    protected static ?int $navigationSort = 4;

    public function getSubheading(): ?string
    {
        return 'Botones, menú, pie, etiquetas del formulario y avisos del sitio. Dejá un campo vacío para usar el texto original. '
            . 'Los títulos que ya se editan en «Textos de las páginas» o «Inicio» tienen prioridad sobre estos.';
    }

    public function save(): void
    {
        parent::save();

        // Olvida las traducciones ya cargadas en este proceso para que el cambio se vea enseguida.
        app('translator')->setLoaded([]);
    }

    protected function prepareForFill(string $group, array $values): array
    {
        $items = [];
        foreach (UiStrings::catalog() as $texts) {
            foreach ($texts as $text) {
                $items[UiStrings::fieldKey($text)] = [
                    'es' => $values['es'][$text] ?? null,
                    'pt' => $values['pt'][$text] ?? null,
                ];
            }
        }

        return ['items' => $items];
    }

    protected function prepareForSave(string $group, array $values): array
    {
        $es = $pt = [];
        foreach (UiStrings::catalog() as $texts) {
            foreach ($texts as $text) {
                $item = $values['items'][UiStrings::fieldKey($text)] ?? [];
                if (filled($item['es'] ?? null)) {
                    $es[$text] = trim($item['es']);
                }
                if (filled($item['pt'] ?? null)) {
                    $pt[$text] = trim($item['pt']);
                }
            }
        }

        return ['es' => $es, 'pt' => $pt];
    }

    public function form(Schema $schema): Schema
    {
        $edited = fn (array $texts) => collect($texts)
            ->filter(fn ($t) => filled(data_get($this->data, 'ui.items.' . UiStrings::fieldKey($t) . '.es'))
                || filled(data_get($this->data, 'ui.items.' . UiStrings::fieldKey($t) . '.pt')))
            ->count();

        $sections = [];
        foreach (UiStrings::catalog() as $area => $texts) {
            $sections[] = Section::make(UiStrings::AREAS[$area] ?? $area)
                ->description(fn () => count($texts) . ' textos' . (($n = $edited($texts)) ? " · {$n} editados" : ''))
                ->collapsible()
                ->collapsed()
                ->schema(array_map(fn (string $text) => $this->row($text), $texts));
        }

        return $schema->components($sections);
    }

    protected function row(string $text): Grid
    {
        $key = 'ui.items.' . UiStrings::fieldKey($text);
        $long = mb_strlen($text) > 70;
        $field = fn (string $name) => $long
            ? Textarea::make($name)->rows(2)->autosize()
            : TextInput::make($name);

        $help = Str::contains($text, [':name', ':hours'])
            ? 'Dejá :name / :hours tal cual: se reemplazan por el nombre de la persona y el horario.'
            : null;

        return Grid::make(2)->schema([
            $field("{$key}.es")
                ->label($text)
                ->placeholder($text)
                ->helperText($help),
            $field("{$key}.pt")
                ->label('Portugués')
                ->placeholder(UiStrings::defaultPt($text) ?? $text),
        ]);
    }
}
