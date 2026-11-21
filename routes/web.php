<?php

use App\Http\Controllers\LeadController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

/*
| Sitio público en español (sin prefijo) y portugués (/pt).
| Las URLs de cada idioma se definen en config/site.php.
*/

foreach (Locales::ALL as $locale => $config) {
    $path = fn (string $key) => config("site.routes.{$key}.{$locale}");

    Route::middleware(SetLocale::class . ':' . $locale)
        ->prefix($config['prefix'])
        ->name("{$locale}.")
        ->group(function () use ($path) {
            Route::get('/', [SiteController::class, 'home'])->name('home');
            Route::get($path('works'), [SiteController::class, 'works'])->name('works');
            Route::get($path('works') . '/{work:slug}', [SiteController::class, 'work'])->name('works.show');
            Route::get($path('gallery'), [SiteController::class, 'gallery'])->name('gallery');
            Route::get($path('brands'), [SiteController::class, 'brands'])->name('brands');
            Route::get($path('process'), [SiteController::class, 'process'])->name('process');
            Route::get($path('about'), [SiteController::class, 'about'])->name('about');
            Route::get($path('faq'), [SiteController::class, 'faq'])->name('faq');
            Route::get($path('news'), [SiteController::class, 'news'])->name('news');
            Route::get($path('news') . '/{slug}', [SiteController::class, 'article'])->name('news.show');
            Route::get($path('meeting'), [SiteController::class, 'meeting'])->name('meeting');
            Route::post($path('meeting'), [LeadController::class, 'store'])->name('leads.store')->middleware('throttle:leads');
            Route::get($path('privacy'), [SiteController::class, 'privacy'])->name('privacy');
        });
}

Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('llms.txt', [SeoController::class, 'llms'])->name('llms');
