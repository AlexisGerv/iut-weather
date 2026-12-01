<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function associate(Request $request, Place $place): RedirectResponse
    {
        $request->user()->places()->syncWithoutDetaching($place);

        return redirect()->route('dashboard', ['place' => $place]);
    }

    public function dissociate(Request $request, Place $place): RedirectResponse
    {
        $request->user()->places()->detach($place);

        return redirect()->route('dashboard', ['place' => $place]);
    }
}
