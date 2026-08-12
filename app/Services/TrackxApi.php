<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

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

    public function collection(string $resource, int $limit = 100): array
    {
        $response = $this->client()->get($resource, ['$top' => $limit]);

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

    public function find(string $resource, string $id): ?array
    {
        $response = $this->client()->get("{$resource}({$id})");
        return $response->successful() ? $response->json() : null;
    }

    public function create(string $resource, array $data): array
    {
        return $this->result($this->client()->post($resource, $data));
    }

    public function update(string $resource, string $id, array $data): array
    {
        return $this->result($this->client()->patch("{$resource}({$id})", $data));
    }

    public function delete(string $resource, string $id): array
    {
        return $this->result($this->client()->delete("{$resource}({$id})"));
    }

    private function result($response): array
    {
        return $response->successful() ? ['ok' => true] : ['ok' => false, 'message' => $response->json('message') ?? $response->body() ?: 'TrackX API request failed.'];
    }
}
