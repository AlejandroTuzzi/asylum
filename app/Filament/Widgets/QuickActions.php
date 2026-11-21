<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\AiChat;
use App\Filament\Pages\Settings\HeroSettings;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Resources\PressItems\PressItemResource;
use App\Filament\Resources\Works\WorkResource;
use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Lead;
use App\Models\Testimonial;
use App\Models\Work;
use App\Support\Ai\OpenAi;
use Filament\Widgets\Widget;

/** Accesos rápidos + pendientes del brief para poder lanzar. */
class QuickActions extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.quick-actions';

    protected function getViewData(): array
    {
        $isAdmin = (bool) auth()->user()?->isAdmin();

        $actions = [
            ['label' => 'Nueva obra', 'icon' => 'heroicon-o-paint-brush', 'url' => WorkResource::getUrl('create')],
            ['label' => 'Escribir artículo con IA', 'icon' => 'heroicon-o-sparkles', 'url' => ArticleResource::getUrl('create')],
            ['label' => 'Subir fotos a la galería', 'icon' => 'heroicon-o-photo', 'url' => GalleryItemResource::getUrl()],
            $isAdmin
                ? ['label' => 'Cambiar la portada', 'icon' => 'heroicon-o-film', 'url' => HeroSettings::getUrl()]
                : ['label' => 'Cargar nota de prensa', 'icon' => 'heroicon-o-megaphone', 'url' => PressItemResource::getUrl()],
            ['label' => 'Chat con ChatGPT', 'icon' => 'heroicon-o-chat-bubble-left-right', 'url' => AiChat::getUrl()],
            ['label' => 'Ver el sitio', 'icon' => 'heroicon-o-arrow-top-right-on-square', 'url' => url('/'), 'external' => true],
        ];

        return [
            'actions' => $actions,
            // La lista de pendientes apunta a ajustes: solo la ven los administradores.
            'checklist' => $isAdmin ? $this->checklist() : [],
        ];
    }

    protected function checklist(): array
    {
        $works = Work::where('is_published', true)->count();
        $permitted = Work::where('is_published', true)->where('client_permission', true)->count();

        return [
            ['ok' => filled(setting('general.whatsapp')), 'label' => 'Número de WhatsApp cargado', 'url' => url('/admin/ajustes?tab=contacto-y-redes::data::tab')],
            ['ok' => filled(setting('general.calendly_url')), 'label' => 'Enlace de Calendly (evento de 60 min)', 'url' => url('/admin/ajustes?tab=calendly::data::tab')],
            ['ok' => filled(setting('general.email')), 'label' => 'Email hola@asylummurales.com creado y cargado', 'url' => url('/admin/ajustes?tab=contacto-y-redes::data::tab')],
            ['ok' => filled(setting('general.logo')) || filled(setting('general.logo_light')), 'label' => 'Logo cargado', 'url' => url('/admin/ajustes')],
            ['ok' => filled(setting('hero.video_file')) || filled(setting('hero.youtube_url')) || filled(setting('hero.slides')), 'label' => 'Video o imágenes de portada', 'url' => HeroSettings::getUrl()],
            ['ok' => $works >= 6, 'label' => "Al menos 6 obras publicadas (hay {$works})", 'url' => WorkResource::getUrl()],
            ['ok' => $works > 0 && $permitted === $works, 'label' => "Permiso para nombrar cada obra ({$permitted} de {$works})", 'url' => WorkResource::getUrl()],
            ['ok' => (bool) setting('home.stats_confirmed'), 'label' => 'Cifras confirmadas por Lucas (340 murales, 3.000 m², años)', 'url' => url('/admin/inicio?tab=cifras-y-lucas::data::tab')],
            ['ok' => Testimonial::where('is_published', true)->exists(), 'label' => 'Al menos un testimonio con permiso (opcional)', 'url' => url('/admin/testimonios')],
            ['ok' => GalleryItem::exists(), 'label' => 'Galería con fotos o videos', 'url' => GalleryItemResource::getUrl()],
            ['ok' => Article::where('status', 'published')->exists(), 'label' => 'Primera novedad publicada', 'url' => ArticleResource::getUrl()],
            ['ok' => OpenAi::isConfigured(), 'label' => 'ChatGPT conectado', 'url' => url('/admin/ajustes-ia')],
            ['ok' => filled(setting('general.ga4_id')), 'label' => 'Google Analytics 4 conectado', 'url' => url('/admin/ajustes?tab=analitica::data::tab')],
            ['ok' => Lead::exists(), 'label' => 'Formulario probado (enviá una consulta de prueba)', 'url' => lroute('meeting', [], 'es')],
        ];
    }
}
