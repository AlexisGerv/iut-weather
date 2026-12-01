<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ShowCurrentWeather extends Command
{
    protected $signature = 'weather:current {place}';

    protected $description = 'Display the current weather of a place';

    public function handle(): int
    {
        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $this->argument('place'),
            'appid' => config('services.openweather.key'),
            'units' => 'metric',
            'lang' => 'fr',
        ]);

        if ($response->failed()) {
            $this->error('Unable to get the weather for this place.');

            return self::FAILURE;
        }

        $weather = $response->json();

        $this->info('Current weather in '.$weather['name'].' ('.$weather['sys']['country'].')');

        $this->table(
            ['Description', 'Temperature', 'Feels like', 'Humidity', 'Wind'],
            [[
                $weather['weather'][0]['description'],
                $weather['main']['temp'].' °C',
                $weather['main']['feels_like'].' °C',
                $weather['main']['humidity'].' %',
                $weather['wind']['speed'].' m/s',
            ]],
        );

        return self::SUCCESS;
    }
}
