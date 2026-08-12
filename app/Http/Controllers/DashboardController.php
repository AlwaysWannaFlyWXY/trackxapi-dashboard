<?php

namespace App\Http\Controllers;

use App\Services\TrackxApi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(TrackxApi $api): View
    {
        $resources = ['Musics', 'Albums', 'Artists', 'Genres'];
        $collections = collect($resources)->mapWithKeys(fn (string $resource) => [$resource => $api->collection($resource)]);

        return view('dashboard.index', [
            'reachable' => $api->isReachable(),
            'collections' => $collections,
            'counts' => $collections->map(fn (array $items) => count($items)),
        ]);
    }
}
