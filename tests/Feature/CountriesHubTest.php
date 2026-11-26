<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Country;
use App\Models\ProfileDetail;
use App\Models\User;
use App\Services\SitemapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CountriesHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_hub_lists_countries_and_cities_with_enough_profiles_and_is_in_sitemap(): void
    {
        Cache::flush();
        $country = Country::create(['name' => 'Chile', 'iso_code' => 'CL', 'slug' => 'chile', 'is_active' => true]);
        Country::create(['name' => 'Peru', 'iso_code' => 'PE', 'slug' => 'peru', 'is_active' => false]);
        $big = City::create(['country_id' => $country->id, 'name' => 'Santiago', 'slug' => 'santiago', 'is_active' => true]);
        $small = City::create(['country_id' => $country->id, 'name' => 'Arica', 'slug' => 'arica', 'is_active' => true]);

        foreach ([[$big, 3], [$small, 1]] as [$city, $n]) {
            for ($i = 0; $i < $n; $i++) {
                $user = User::factory()->create([
                    'user_type' => 'sugar_baby', 'is_active' => true,
                    'country_id' => $country->id, 'city_id' => $city->id,
                ]);
                ProfileDetail::updateOrCreate(['user_id' => $user->id], ['is_private' => false]);
            }
        }

        $this->get('/sugar-babies')
            ->assertOk()
            ->assertSee(route('archive.country', 'chile'), false)
            ->assertSee(route('archive.city', ['chile', 'santiago']), false)
            ->assertDontSee(route('archive.city', ['chile', 'arica']), false)
            ->assertDontSee(route('archive.country', 'peru'), false)
            ->assertSee('<link rel="canonical" href="'.route('archive.countries').'">', false)
            ->assertSee('"@type": "BreadcrumbList"', false);

        $this->get(route('archive.city', ['chile', 'santiago']))->assertOk();

        $this->assertContains(route('archive.countries'), array_column((new SitemapService)->collectUrls(), 'loc'));
    }
}
