<?php

namespace App\Mcp\Resources;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\MimeType;
use Laravel\Mcp\Server\Attributes\Uri;
use Laravel\Mcp\Server\Resource;

#[Uri('weather://user/places')]
#[MimeType('application/json')]
#[Description('The places saved by the authenticated user, with their coordinates. The pivot tells if the place is the favorite one.')]
class UserPlaces extends Resource
{
    public function handle(Request $request): Response
    {
        return Response::text($request->user()->places->toJson());
    }
}
