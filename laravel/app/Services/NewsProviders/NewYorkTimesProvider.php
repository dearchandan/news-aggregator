<?php

namespace App\Services\NewsProviders;

use App\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewYorkTimesProvider implements NewsProviderInterface
{
    private string $apiKey;
    private string $baseUrl = 'https://api.nytimes.com/svc';

    public function __construct()
    {
        $this->apiKey = config('services.nytimes.key');
    }

    public function fetchArticles(?string $category = null, ?string $query = null): array
    {
        try {
            $params = ['api-key' => $this->apiKey];

            if ($query) {
                return $this->searchArticles($query);
            }

            $section = $category ?? 'home';
            $response = Http::get(
                "{$this->baseUrl}/topstories/v2/{$section}.json",
                $params
            );

            if ($response->successful()) {
                $data = $response->json();
                return $data['results'] ?? [];
            }

            Log::error('NYT API fetch failed', ['status' => $response->status()]);
            return [];
        } catch (\Exception $e) {
            Log::error('NYT API exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    private function searchArticles(string $query): array
    {
        $response = Http::get("{$this->baseUrl}/search/v2/articlesearch.json", [
            'api-key' => $this->apiKey,
            'q' => $query,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['response']['docs'] ?? [];
        }

        return [];
    }

    public function getProviderName(): string
    {
        return 'nytimes';
    }

    public function normalizeArticle(array $rawArticle): array
    {
        $multimedia = $rawArticle['multimedia'] ?? [];
        $imageUrl = null;

        if (!empty($multimedia)) {
            $image = is_array($multimedia[0]) ? $multimedia[0] : null;
            $imageUrl = $image['url'] ?? null;
            
            if ($imageUrl && !str_starts_with($imageUrl, 'http')) {
                $imageUrl = 'https://www.nytimes.com/' . ltrim($imageUrl, '/');
            }
        }

        return [
            'external_id' => $rawArticle['uri'] ?? $rawArticle['_id'] ?? md5($rawArticle['url'] ?? ''),
            'source' => $this->getProviderName(),
            'title' => $rawArticle['title'] ?? $rawArticle['headline']['main'] ?? '',
            'description' => $rawArticle['abstract'] ?? '',
            'content' => $rawArticle['lead_paragraph'] ?? $rawArticle['snippet'] ?? '',
            'author' => $rawArticle['byline'] ?? 'New York Times',
            'category' => $rawArticle['section'] ?? 'general',
            'url' => $rawArticle['url'] ?? $rawArticle['web_url'] ?? '',
            'image_url' => $imageUrl,
            'published_at' => $rawArticle['published_date'] ?? $rawArticle['pub_date'] ?? now(),
        ];
    }
}