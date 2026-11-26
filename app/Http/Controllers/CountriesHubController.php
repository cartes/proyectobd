<?php

namespace App\Http\Controllers;

use App\Services\CountryDirectoryService;

class CountriesHubController extends Controller
{
    /** Índice público de países y principales ciudades: /sugar-babies */
    public function index(CountryDirectoryService $directory)
    {
        return view('archive.countries', ['countries' => $directory->hub()]);
    }
}
