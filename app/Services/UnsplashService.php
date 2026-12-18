<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UnsplashService
{
    private function client()
    {
        return Http::baseUrl('https://api.unsplash.com')
            ->withHeaders([
                'Authorization' => 'Client-ID '.config('services.unsplash.key'),
                'Accept-Version' => 'v1',
            ])
            ->timeout(10);
    }

    public function search(string $query, int $page = 1, int $perPage = 12): array
    {
        $key = 'unsplash:search:'.md5($query).":$page:$perPage";

        $cached = Cache::get($key);
        if ($cached !== null) {
            return $cached;
        }

        $response = $this->client()->get('/search/photos', [
            'query' => $query,
            'page' => $page,
            'per_page' => $perPage,
        ]);

        if ($response->failed()) {
            return []; // not cached, so it retries next time
        }

        $photos = collect($response->json('results'))
            ->map(fn ($photo) => $this->transform($photo))
            ->all();

        Cache::put($key, $photos, now()->addHours(6));

        return $photos;
    }

    public function trackDownload(string $photoId): void
    {
        try {
            $this->client()->get("/photos/{$photoId}/download");
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function transform(array $photo): array
    {
        $utm = '?utm_source=shutterstories&utm_medium=referral';

        return [
            'id' => $photo['id'],
            'alt' => $photo['alt_description'] ?? $photo['description'] ?? 'Photograph',
            'color' => $photo['color'] ?? null,
            'thumb' => $photo['urls']['small'],
            'image' => $photo['urls']['regular'],
            'photographer' => $photo['user']['name'],
            'photographer_url' => $photo['user']['links']['html'].$utm,
            'photo_url' => $photo['links']['html'].$utm,
        ];
    }
}