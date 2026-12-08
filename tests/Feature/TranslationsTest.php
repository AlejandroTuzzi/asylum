<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Livewire\Livewire;
use Tests\TestCase;

class TranslationsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * El idioma de respaldo también es español: si falta una clave, el usuario ve
     * «validation.min.string». Cada clave de Laravel tiene que estar en ES y PT.
     */
    public function test_every_framework_message_is_translated(): void
    {
        $source = base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en');

        foreach (['validation', 'auth', 'passwords', 'pagination'] as $file) {
            $expected = array_keys(Arr::dot(Arr::except(require "{$source}/{$file}.php", ['custom', 'attributes'])));

            foreach (['es', 'pt'] as $locale) {
                $path = lang_path("{$locale}/{$file}.php");
                $this->assertFileExists($path);
                $missing = array_diff($expected, array_keys(Arr::dot(require $path)));
                $this->assertSame([], array_values($missing), "Faltan en {$locale}/{$file}.php");
            }
        }
    }

    public function test_short_password_shows_a_readable_message(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $component = Livewire::test(ManageUsers::class)
            ->callAction(TestAction::make('edit')->table($admin), data: ['password' => 'corta1'])
            ->assertHasFormErrors(['password']);

        $messages = implode(' | ', $component->errors()->all());
        $this->assertStringContainsString('al menos 10 caracteres', $messages);
        $this->assertStringNotContainsString('validation.', $messages);
    }
}
