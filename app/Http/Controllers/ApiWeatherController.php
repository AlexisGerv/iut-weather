<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiWeatherController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $request->query('place'),
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
            'lang' => 'fr',
        ]);

        return response()->json($response->json(), $response->status());
    }
}
