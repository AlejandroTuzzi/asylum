<?php

namespace App\Providers;

use App\Support\Seo;
use App\Support\Settings;
use App\Support\Translation\OverridableLoader;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Translation\Loader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);
        $this->app->scoped(Seo::class);

        // Los textos fijos del sitio se pueden editar desde el back office («Textos de la interfaz»).
        $this->app->extend('translation.loader', fn (Loader $loader) => new OverridableLoader($loader));
    }

    public function boot(): void
    {
        // En desarrollo avisa (en el log) de consultas N+1 que frenan el sitio.
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(fn ($model, $relation) => logger()->warning('Lazy loading: ' . $model::class . '::' . $relation));

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Formulario de contacto: máximo 4 envíos por minuto y 20 por día por IP.
        RateLimiter::for('leads', fn (Request $request) => [
            Limit::perMinute(4)->by($request->ip()),
            Limit::perDay(20)->by($request->ip()),
        ]);

        View::composer('site.*', function ($view) {
            $view->with('seo', app(Seo::class));
        });
    }
}
