<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Description('Write a short weather report for a place, with advice on what to wear today.')]
class WeatherReport extends Prompt
{
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'place' => 'required|string',
        ]);

        return Response::text(
            "Use the place-weather tool to get the current weather in {$validated['place']}. "
            .'Then write a short weather report in French with the temperature, the sky and the wind, '
            .'and give one piece of advice on what to wear today.'
        );
    }

    public function arguments(): array
    {
        return [
            new Argument('place', 'The city name, for example "Dijon".', required: true),
        ];
    }
}
