<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeocodeRequest;
use App\Traits\CreateUserPlace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    use CreateUserPlace;

    public function __invoke(GeocodeRequest $request): RedirectResponse
    {
        $locations = Http::get('https://api.openweathermap.org/geo/1.0/direct', [
            'q' => $request->validated('place'),
            'limit' => 1,
            'appid' => config('services.openweather.key'),
        ])->json();

        if (empty($locations[0])) {
            return back()->withErrors(['place' => 'City not found.'])->withInput();
        }

        $place = $this->createUserPlace($request->user(), $locations[0], $request->boolean('link'));

        return redirect()->route('dashboard', ['place' => $place]);
    }
}
