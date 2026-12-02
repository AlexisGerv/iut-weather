<?php

namespace App\Mcp\Servers;

use App\Mcp\Prompts\WeatherReport;
use App\Mcp\Resources\UserPlaces;
use App\Mcp\Tools\PlaceWeather;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Weather')]
#[Version('1.0.0')]
#[Instructions('Gives the current weather of any city with OpenWeather, and the places saved by the authenticated user.')]
class WeatherServer extends Server
{
    protected array $tools = [
        PlaceWeather::class,
    ];

    protected array $resources = [
        UserPlaces::class,
    ];

    protected array $prompts = [
        WeatherReport::class,
    ];
}
