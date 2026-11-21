<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Concerns\AdminOnlyPage;
use App\Support\Settings;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;

/**
 * Base para páginas de ajustes: cada página edita uno o más grupos de `settings`.
 * Los campos se nombran «grupo.campo» (ej: «hero.title.es»).
 */
abstract class SettingsPage extends Page
{
    use AdminOnlyPage;

    /** @var array<int, string> Grupos de ajustes que edita esta página. */
    protected static array $groups = [];

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(Settings::class);

        $state = [];
        foreach (static::$groups as $group) {
            $state[$group] = $this->prepareForFill($group, $settings->group($group));
        }

        $this->form->fill($state);
    }

    protected function prepareForFill(string $group, array $values): array
    {
        return $values;
    }

    protected function prepareForSave(string $group, array $values): array
    {
        return $values;
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Guardar cambios')
                            ->icon('heroicon-o-check')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->sticky()->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $settings = app(Settings::class);

        foreach (static::$groups as $group) {
            $current = $settings->group($group);
            $values = $this->prepareForSave($group, $state[$group] ?? []);
            $settings->put($group, array_replace($current, $values));
        }

        Cache::forget('sitemap.xml');

        Notification::make()
            ->title('Cambios guardados')
            ->body('Ya se ven en el sitio.')
            ->success()
            ->send();
    }
}
