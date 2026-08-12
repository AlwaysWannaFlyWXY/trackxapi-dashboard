<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TrackxApi
{
    private function client(): PendingRequest
    {
        return Http::baseUrl(rtrim(config('services.trackx.url'), '/'))
            ->acceptJson()
            ->timeout((int) config('services.trackx.timeout'));
    }

    public function login(string $email, string $password): array
    {
        $response = $this->client()->post('CmsLogin', compact('email', 'password'));

        if ($response->failed()) {
            return ['ok' => false, 'message' => $response->json('message') ?? $response->body() ?: 'Unable to sign in.'];
        }

        return ['ok' => true, 'user' => $response->json()];
    }

    public function collection(string $resource, int $limit = 8): array
    {
        $response = $this->client()->get($resource, ['$top' => $limit, '$orderby' => 'CreatedAt desc']);

        if ($response->failed()) {
            return [];
        }

        $data = $response->json();
        return $data['value'] ?? $data ?? [];
    }

    public function isReachable(): bool
    {
        return $this->client()->get('Musics', ['$top' => 1])->successful();
    }
}
