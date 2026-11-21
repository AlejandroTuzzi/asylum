<?php

namespace App\Filament\Pages\Settings;

use App\Support\Ai\BrandVoice;
use App\Support\Ai\OpenAi;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Crypt;
use Throwable;
use UnitEnum;

class AiSettings extends SettingsPage
{
    protected static array $groups = ['ai'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Ajustes';

    protected static ?string $navigationLabel = 'Inteligencia artificial';

    protected static ?string $title = 'Inteligencia artificial (ChatGPT)';

    protected static ?string $slug = 'ajustes-ia';

    protected static ?int $navigationSort = 3;

    protected function prepareForFill(string $group, array $values): array
    {
        // La clave nunca vuelve al navegador: solo se indica si está cargada.
        $values['api_key'] = null;

        return $values;
    }

    protected function prepareForSave(string $group, array $values): array
    {
        if (filled($values['api_key'] ?? null)) {
            $values['api_key'] = Crypt::encryptString(trim($values['api_key']));
        } else {
            unset($values['api_key']); // conserva la guardada
        }

        return $values;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Conexión con OpenAI')
                ->icon(Heroicon::OutlinedKey)
                ->schema([
                    Text::make(fn () => OpenAi::isConfigured() ? '✅ Hay una clave cargada y guardada cifrada.' : '⚠️ Todavía no hay clave. Creala en platform.openai.com › API keys.'),
                    TextInput::make('ai.api_key')
                        ->label('Clave de la API (sk-…)')
                        ->password()
                        ->revealable()
                        ->autocomplete('off')
                        ->helperText('Dejalo vacío para mantener la clave actual. Se guarda cifrada en la base de datos.'),
                    Select::make('ai.model')
                        ->label('Modelo')
                        ->options(OpenAi::MODELS)
                        ->default('gpt-5-mini')
                        ->native(false),
                    Actions::make([
                        Action::make('test')
                            ->label('Probar conexión')
                            ->icon(Heroicon::OutlinedBolt)
                            ->color('gray')
                            ->action(function () {
                                try {
                                    $reply = app(OpenAi::class)->chat([['role' => 'user', 'content' => 'Respondé solo: OK']]);
                                    Notification::make()->title('Conexión correcta')->body('Respuesta: ' . $reply['content'])->success()->send();
                                } catch (Throwable $e) {
                                    Notification::make()->title('No funcionó')->body($e->getMessage())->danger()->send();
                                }
                            }),
                    ]),
                ]),
            Section::make('Voz de marca')
                ->description('La IA siempre sigue las reglas de redacción del brief (voseo, palabras a usar y evitar, nunca inventar cifras ni precios). Podés sumar indicaciones.')
                ->icon(Heroicon::OutlinedChatBubbleBottomCenterText)
                ->schema([
                    Textarea::make('ai.extra_instructions')
                        ->label('Indicaciones adicionales')
                        ->rows(4)
                        ->placeholder('Ej: mencioná siempre que filmamos todo el proceso.'),
                    Text::make(BrandVoice::DEFAULT_GUIDE)->extraAttributes(['class' => 'whitespace-pre-line text-sm opacity-70']),
                ])->collapsible(),
        ]);
    }
}
