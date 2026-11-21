<?php

namespace Tests\Feature;

use App\Filament\Pages\Settings\HeroSettings;
use App\Filament\Pages\Settings\InterfaceTexts;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Widgets\LatestLeads;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\StatsOverview;
use App\Models\Article;
use App\Models\Lead;
use App\Models\User;
use App\Models\Work;
use App\Support\Settings;
use App\Support\UiStrings;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RolesAndTextsTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_only_reaches_content_sections(): void
    {
        $work = Work::create(['slug' => 'w', 'title' => ['es' => 'W'], 'is_published' => true]);
        $article = Article::create(['title' => ['es' => 'A'], 'slug' => ['es' => 'a'], 'status' => 'draft']);
        $lead = Lead::create(['name' => 'L', 'email' => 'l@x.com']);

        $this->actingAs(User::factory()->editor()->create());

        foreach (['/admin', '/admin/obras', '/admin/obras/create', "/admin/obras/{$work->id}/edit", '/admin/galeria',
            '/admin/novedades', '/admin/novedades/create', "/admin/novedades/{$article->id}/edit",
            '/admin/prensa', '/admin/clientes', '/admin/testimonios', '/admin/asistente', '/admin/profile'] as $url) {
            $this->assertSame(200, $this->get($url)->status(), "El editor debería poder entrar a {$url}");
        }

        foreach (['/admin/portada', '/admin/inicio', '/admin/paginas', '/admin/textos-interfaz', '/admin/ajustes', '/admin/seo',
            '/admin/ajustes-ia', '/admin/servicios', '/admin/preguntas-frecuentes', '/admin/consultas',
            "/admin/consultas/{$lead->id}/edit", '/admin/usuarios'] as $url) {
            $this->assertSame(403, $this->get($url)->status(), "El editor NO debería poder entrar a {$url}");
        }
    }

    public function test_editor_menu_and_dashboard_hide_settings_and_leads(): void
    {
        Lead::create(['name' => 'Juana Confidencial', 'email' => 'juana@x.com']);

        $this->actingAs(User::factory()->editor()->create());
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Obras')
            ->assertDontSee('Textos de las páginas')
            ->assertDontSee('Usuarios');
        $this->assertFalse(LatestLeads::canView());
        Livewire::test(QuickActions::class)->assertSee('Nueva obra')->assertDontSee('Pendientes para lanzar')->assertDontSee('Cambiar la portada');
        Livewire::test(StatsOverview::class)->assertSee('Obras publicadas')->assertDontSee('Consultas sin responder');
    }

    /** Test aparte: Filament arma el menú una vez por proceso. */
    public function test_admin_menu_and_dashboard_show_everything(): void
    {
        Lead::create(['name' => 'Juana Confidencial', 'email' => 'juana@x.com']);

        $this->actingAs(User::factory()->admin()->create());
        $this->get('/admin')->assertOk()->assertSee('Textos de las páginas')->assertSee('Usuarios');
        $this->assertTrue(LatestLeads::canView());
        Livewire::test(LatestLeads::class)->assertSee('Juana Confidencial');
        Livewire::test(QuickActions::class)->assertSee('Pendientes para lanzar');
        Livewire::test(StatsOverview::class)->assertSee('Consultas sin responder');
    }

    public function test_editor_cannot_save_settings_via_livewire(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Livewire::test(HeroSettings::class)->assertForbidden();
    }

    public function test_inactive_users_cannot_enter(): void
    {
        $this->actingAs(User::factory()->admin()->inactive()->create());

        $this->assertSame(403, $this->get('/admin')->status());
    }

    public function test_admin_creates_an_editor_and_cannot_demote_itself(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(ManageUsers::class)
            ->callAction('create', data: [
                'name' => 'Empleada',
                'email' => 'empleada@asylummurales.com',
                'role' => User::ROLE_EDITOR,
                'password' => 'ClaveSegura2026',
                'is_active' => true,
            ])
            ->assertHasNoFormErrors();

        $editor = User::where('email', 'empleada@asylummurales.com')->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $editor->role);
        $this->assertTrue($editor->is_active);
        $this->assertFalse($editor->isAdmin());

        // El rol y «activo» están bloqueados para uno mismo: aunque se intente, no cambian.
        Livewire::test(ManageUsers::class)
            ->callAction(TestAction::make('edit')->table($admin), data: [
                'name' => 'Yo',
                'role' => User::ROLE_EDITOR,
                'is_active' => false,
            ]);

        $admin->refresh();
        $this->assertSame('Yo', $admin->name);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($admin->is_active);
    }

    public function test_catalog_lists_every_fixed_text_of_the_site(): void
    {
        $all = collect(UiStrings::catalog())->flatten();

        $this->assertContains('Agendá tu reunión', $all);
        $this->assertContains('Enviar consulta', $all);
        $this->assertContains('Lucas «Asylum» Bertone', $all);
        $this->assertContains('Esta pared todavía está en blanco.', $all);
        $this->assertGreaterThan(130, $all->count());
        $this->assertSame($all->count(), $all->unique()->count());
    }

    public function test_interface_texts_are_saved_and_shown_on_the_site(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $key = UiStrings::fieldKey('Agendá tu reunión');

        Livewire::test(InterfaceTexts::class)
            ->set("data.ui.items.{$key}.es", 'Reservá tu charla')
            ->set("data.ui.items.{$key}.pt", 'Reserve sua conversa')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Reservá tu charla', app(Settings::class)->get('ui.es')['Agendá tu reunión']);

        $this->get('/')->assertOk()->assertSee('Reservá tu charla')->assertDontSee('Agendá tu reunión</');
        $this->get('/pt')->assertOk()->assertSee('Reserve sua conversa');

        // Vaciar el campo vuelve al texto original.
        Livewire::test(InterfaceTexts::class)
            ->set("data.ui.items.{$key}.es", '')
            ->call('save');

        $this->assertArrayNotHasKey('Agendá tu reunión', app(Settings::class)->get('ui.es'));
    }
}
