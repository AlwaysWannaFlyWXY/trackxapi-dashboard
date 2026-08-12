<?php

namespace App\Http\Controllers;

use App\Services\TrackxApi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(TrackxApi $api): View
    {
        $resources = ['Musics', 'Artists', 'Albums', 'Genres', 'Users'];
        $collections = collect($resources)->mapWithKeys(fn (string $resource) => [$resource => $api->collection($resource)]);

        return view('dashboard.index', [
            'reachable' => $api->isReachable(),
            'collections' => $collections,
            'counts' => collect([
                'Tracks' => count($collections['Musics']),
                'Artists' => count($collections['Artists']),
                'Albums' => count($collections['Albums']),
                'Genres' => count($collections['Genres']),
                'App users' => count($collections['Users']),
            ]),
            'chartLabels' => ['Tracks', 'Artists', 'Albums', 'Genres', 'App users'],
            'chartValues' => [count($collections['Musics']), count($collections['Artists']), count($collections['Albums']), count($collections['Genres']), count($collections['Users'])],
        ]);
    }
}
