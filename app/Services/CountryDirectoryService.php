<?php

namespace App\Services;

use App\Models\City;
use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Datos del directorio público de países/ciudades (hub /sugar-babies y enlaces cruzados).
 * Usa los mismos criterios que el sitemap: ciudades con >= MIN_CITY_PROFILES perfiles públicos.
 */
class CountryDirectoryService
{
    public const CACHE_KEY = 'archive.countries_hub';

    public const CACHE_TTL = 3600;

    /**
     * Países activos con sus ciudades indexables (ordenadas por nº de perfiles).
     * Cada país trae `hub_cities` (colección de City con `profiles_total`) y `profiles_total`.
     */
    public function hub(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $countries = Country::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug', 'iso_code']);

            $countryTotals = $this->publicBabies()
                ->whereNotNull('country_id')
                ->selectRaw('country_id, COUNT(*) as total')
                ->groupBy('country_id')
                ->pluck('total', 'country_id');

            $cityTotals = $this->publicBabies()
                ->whereNotNull('city_id')
                ->selectRaw('city_id, COUNT(*) as total')
                ->groupBy('city_id')
                ->havingRaw('COUNT(*) >= ?', [SitemapService::MIN_CITY_PROFILES])
                ->pluck('total', 'city_id');

            $cities = $cityTotals->isEmpty() ? collect() : City::active()
                ->whereIn('id', $cityTotals->keys())
                ->get(['id', 'country_id', 'name', 'slug'])
                ->each(fn ($city) => $city->profiles_total = (int) $cityTotals[$city->id])
                ->sortByDesc('profiles_total')
                ->groupBy('country_id');

            return $countries->each(function ($country) use ($cities, $countryTotals) {
                $country->profiles_total = (int) ($countryTotals[$country->id] ?? 0);
                $country->hub_cities = ($cities[$country->id] ?? collect())->values();
            });
        });
    }

    /** Otras ciudades indexables del mismo país (excluye la actual). */
    public function otherCities(Country $country, City $city, int $limit = 12): Collection
    {
        $match = $this->hub()->firstWhere('id', $country->id);

        return $match
            ? $match->hub_cities->where('id', '!=', $city->id)->take($limit)->values()
            : collect();
    }

    protected function publicBabies()
    {
        return User::query()
            ->where('user_type', 'sugar_baby')
            ->where('is_active', true)
            ->where('show_on_public_pages', true)
            ->whereHas('profileDetail', fn ($q) => $q->where('is_private', false));
    }
}
