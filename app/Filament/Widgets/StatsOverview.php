<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Models\GalleryItem;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Works\WorkResource;
use App\Models\Article;
use App\Models\Lead;
use App\Models\Work;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $content = [
            Stat::make('Obras publicadas', Work::where('is_published', true)->count())
                ->description(Work::where('is_featured', true)->where('is_published', true)->count() . ' destacadas en Inicio')
                ->descriptionIcon('heroicon-m-paint-brush')
                ->url(WorkResource::getUrl()),
            Stat::make('Novedades publicadas', Article::where('status', 'published')->where('published_at', '<=', now())->count())
                ->description(Article::where('status', 'draft')->count() . ' borradores')
                ->descriptionIcon('heroicon-m-newspaper')
                ->url(ArticleResource::getUrl()),
        ];

        // Los editores solo cargan contenido: no ven datos de consultas (son datos personales).
        if (! auth()->user()?->isAdmin()) {
            return [
                ...$content,
                Stat::make('Fotos y videos en la galería', GalleryItem::count())
                    ->descriptionIcon('heroicon-m-photo')
                    ->description('Galería')
                    ->url(GalleryItemResource::getUrl()),
            ];
        }

        $days = collect(range(13, 0))->map(fn ($d) => now()->subDays($d)->toDateString());
        $perDay = Lead::query()->where('created_at', '>=', now()->subDays(14)->startOfDay())
            ->selectRaw('DATE(created_at) as d, count(*) as c')->groupBy('d')->pluck('c', 'd');
        $chart = $days->map(fn ($d) => (int) ($perDay[$d] ?? 0))->all();

        $new = Lead::where('status', 'new')->count();
        $month = Lead::where('created_at', '>=', now()->subDays(30))->count();
        $won = Lead::where('status', 'won')->where('updated_at', '>=', now()->subDays(90))->count();

        return [
            Stat::make('Consultas sin responder', $new)
                ->description($new ? 'Respondé dentro del horario (8 a 18 h)' : 'Todo al día')
                ->descriptionIcon($new ? 'heroicon-m-bell-alert' : 'heroicon-m-check-circle')
                ->color($new ? 'danger' : 'success')
                ->url(LeadResource::getUrl('index', ['activeTab' => 'new'])),
            Stat::make('Consultas últimos 30 días', $month)
                ->description($won . ' proyectos ganados en 90 días')
                ->chart($chart)
                ->color('primary')
                ->url(LeadResource::getUrl()),
            ...$content,
        ];
    }
}
