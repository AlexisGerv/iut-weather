<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($request->filled('place')) {
            // Loading the place through the user's relation fills $place->pivot when the place is linked
            $place = $user->places()->find($request->integer('place'))
                ?? Place::findOrFail($request->integer('place'));
        } else {
            $place = $user->places()->wherePivot('is_favorite', true)->first();
        }

        $weather = null;
        $forecast = null;

        if ($place) {
            $weather = Http::get('https://api.openweathermap.org/data/2.5/weather', [
                'lat' => $place->latitude,
                'lon' => $place->longitude,
                'appid' => config('services.openweather.key'),
                'units' => 'metric',
                'lang' => 'fr',
            ])->json();

            $forecast = Http::get('https://api.openweathermap.org/data/2.5/forecast', [
                'lat' => $place->latitude,
                'lon' => $place->longitude,
                'appid' => config('services.openweather.key'),
                'units' => 'metric',
                'lang' => 'fr',
            ])->json();
        }

        return view('dashboard', [
            'place' => $place,
            'weather' => $weather,
            'forecast' => $forecast,
            'places' => $user->places,
        ]);
    }
}
