<?php

namespace App\Traits;

use App\Models\Place;
use App\Models\User;
use Illuminate\Support\Str;

trait CreateUserPlace
{
    protected function createUserPlace(User $user, array $location, bool $link): Place
    {
        $place = Place::firstOrCreate(
            ['slug' => Str::slug($location['name'])],
            [
                'name' => $location['name'],
                'latitude' => $location['lat'],
                'longitude' => $location['lon'],
            ],
        );

        if ($link) {
            $user->places()->syncWithoutDetaching($place);
        }

        return $place;
    }
}
