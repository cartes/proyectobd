<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\ProfileDetail;
use App\Models\User;
use App\Services\CountryDirectoryService;

class CityArchiveController extends Controller
{
    public function index(Country $country, City $city, CountryDirectoryService $directory)
    {
        $users = User::where('user_type', 'sugar_baby')
            ->where('country_id', $country->id)
            ->where('city_id', $city->id)
            ->where('is_active', true)
            ->where('show_on_public_pages', true)
            ->where(function ($query) {
                $query->whereDoesntHave('profileDetail')
                    ->orWhereHas('profileDetail', fn ($q) => $q->where('is_private', false));
            })
            ->with(['profileDetail', 'approvedPrimaryPhoto', 'country', 'cityModel'])
            ->latest()
            ->paginate(12);

        $interestsOptions = ProfileDetail::interestsOptions();

        $otherCities = $directory->otherCities($country, $city);

        return view('archive.city', compact('users', 'country', 'city', 'interestsOptions', 'otherCities'));
    }
}
