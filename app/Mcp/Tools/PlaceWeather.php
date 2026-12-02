<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Http;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Get the current weather of a place (city name) from OpenWeather, as JSON. Temperatures are in °C and wind speed in m/s.')]
#[IsReadOnly]
class PlaceWeather extends Tool
{
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'place' => 'required|string',
        ]);

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $validated['place'],
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
            'lang' => 'fr',
        ]);

        if ($response->failed()) {
            return Response::error('Unable to get the weather for this place.');
        }

        return Response::structured($response->json());
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'place' => $schema->string()
                ->description('The city name, for example "Dijon" or "Dijon,FR".')
                ->required(),
        ];
    }
}
