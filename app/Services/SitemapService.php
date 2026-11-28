<?php

namespace App\Services;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\City;
use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

/**
 * Genera el sitemap.xml de forma dinámica (Railway usa contenedores efímeros,
 * así que un archivo estático en public/ se pierde o queda desactualizado en cada deploy).
 * Solo incluye URLs finales (sin redirecciones).
 */
class SitemapService
{
    public const CACHE_KEY = 'sitemap.xml';

    public const CACHE_TTL = 3600;

    public function cached(): string
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => $this->xml());
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function xml(): string
    {
        // Nunca publicar URLs de dominios temporales de ngrok
        if (str_contains(url('/'), 'ngrok') || str_contains((string) config('app.url'), 'ngrok')) {
            URL::forceRootUrl(env('PROD_URL', 'https://big-dad.com'));
            URL::forceScheme('https');
        }

        return $this->buildXml($this->collectUrls());
    }

    /** Mínimo de perfiles públicos para que una página de ciudad sea indexable (y entre al sitemap). */
    public const MIN_CITY_PROFILES = 3;

    public function collectUrls(): array
    {
        $urls = [];

        // Estáticas (sin lastmod: no hay una fecha real de modificación)
        $urls[] = ['loc' => url('/')];
        $urls[] = ['loc' => route('plans.public')];
        $urls[] = ['loc' => route('como-funciona')];
        $urls[] = ['loc' => route('about.index')];
        $urls[] = ['loc' => route('archive.countries')];

        // Índice del blog: fecha del último post publicado
        $latestPost = BlogPost::published()->max('updated_at');
        $urls[] = ['loc' => route('blog.index'), 'lastmod' => $this->date($latestPost)];

        // Blog posts
        foreach (BlogPost::published()->orderBy('updated_at', 'desc')->get(['slug', 'updated_at']) as $post) {
            $urls[] = [
                'loc' => route('blog.show', $post->slug),
                'lastmod' => $this->date($post->updated_at),
            ];
        }

        // Blog categories con posts publicados (lastmod = último post publicado de la categoría)
        $categoryDates = BlogPost::published()
            ->whereNotNull('category_id')
            ->selectRaw('category_id, MAX(updated_at) as last_update')
            ->groupBy('category_id')
            ->pluck('last_update', 'category_id');
        if ($categoryDates->isNotEmpty()) {
            foreach (BlogCategory::whereIn('id', $categoryDates->keys())->get(['id', 'slug']) as $category) {
                $urls[] = [
                    'loc' => route('blog.category', $category->slug),
                    'lastmod' => $this->date($categoryDates[$category->id]),
                ];
            }
        }

        // Perfiles públicos (mismos criterios que las páginas de archivo) agrupados por país y ciudad
        $publicBabies = fn () => User::query()
            ->where('user_type', 'sugar_baby')
            ->where('is_active', true)
            ->where('show_on_public_pages', true)
            ->whereHas('profileDetail', fn ($q) => $q->where('is_private', false));

        $countryDates = $publicBabies()
            ->whereNotNull('country_id')
            ->selectRaw('country_id, MAX(updated_at) as last_update')
            ->groupBy('country_id')
            ->pluck('last_update', 'country_id');

        $cityStats = $publicBabies()
            ->whereNotNull('city_id')
            ->selectRaw('city_id, COUNT(*) as total, MAX(updated_at) as last_update')
            ->groupBy('city_id')
            ->havingRaw('COUNT(*) >= ?', [self::MIN_CITY_PROFILES])
            ->get()
            ->keyBy('city_id');

        // Páginas por país: /sugar-babies para países activos o con contenido SEO;
        // /sugar-daddies solo para países con contenido propio (las demás son noindex).
        $babySlugs = Country::slugsWithSeoContent('sugar_baby');
        $daddySlugs = Country::slugsWithSeoContent('sugar_daddy');

        $countries = Country::where('is_active', true)
            ->orWhereIn('slug', array_merge($babySlugs, $daddySlugs))
            ->orderBy('name')
            ->get();

        foreach ($countries as $country) {
            $lastmod = $this->date($countryDates[$country->id] ?? null);
            if ($country->is_active || in_array($country->slug, $babySlugs, true)) {
                $urls[] = ['loc' => route('archive.country', $country->slug), 'lastmod' => $lastmod];
            }
            if (in_array($country->slug, $daddySlugs, true)) {
                $urls[] = ['loc' => route('archive.country.daddies', $country->slug), 'lastmod' => $lastmod];
            }
        }

        // Ciudades activas con suficientes perfiles públicos
        if ($cityStats->isNotEmpty()) {
            $cities = City::active()
                ->whereIn('id', $cityStats->keys())
                ->whereHas('country', fn ($q) => $q->where('is_active', true))
                ->with('country:id,slug')
                ->orderBy('country_id')
                ->orderBy('name')
                ->get();
            foreach ($cities as $city) {
                $urls[] = [
                    'loc' => route('archive.city', [$city->country->slug, $city->slug]),
                    'lastmod' => $this->date($cityStats[$city->id]->last_update),
                ];
            }
        }

        // Legales
        foreach (['legal.terms', 'legal.privacy', 'legal.rules', 'legal.safety'] as $routeName) {
            $urls[] = ['loc' => route($routeName)];
        }

        return $urls;
    }

    protected function date(mixed $value): ?string
    {
        return $value ? Carbon::parse($value)->toDateString() : null;
    }

    protected function buildXml(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.PHP_EOL;

        foreach ($urls as $url) {
            $xml .= '  <url>'.PHP_EOL;
            $xml .= '    <loc>'.htmlspecialchars($url['loc'], ENT_XML1).'</loc>'.PHP_EOL;
            if (! empty($url['lastmod'])) {
                $xml .= '    <lastmod>'.$url['lastmod'].'</lastmod>'.PHP_EOL;
            }
            $xml .= '  </url>'.PHP_EOL;
        }

        return $xml.'</urlset>';
    }
}
