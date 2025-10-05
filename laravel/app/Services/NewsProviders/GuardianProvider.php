<?php

namespace App\Services\NewsProviders;

use App\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GuardianProvider implements NewsProviderInterface
{
    private string $apiKey;
    private string $baseUrl = 'https://content.guardianapis.com';

    public function __construct()
    {
        $this->apiKey = config('services.guardian.key');
    }

    public function fetchArticles(?string $category = null, ?string $query = null): array
    {
        try {
            $params = [
                'api-key' => $this->apiKey,
                'show-fields' => 'all',
                'page-size' => 50,
            ];

            if ($category) {
                $params['section'] = $category;
            }

            if ($query) {
                $params['q'] = $query;
            }

            $response = Http::get($this->baseUrl . '/search', $params);

            if ($response->successful()) {
                $data = $response->json();
                return $data['response']['results'] ?? [];
            }

            Log::error('Guardian API fetch failed', ['status' => $response->status()]);
            return [];
        } catch (\Exception $e) {
            Log::error('Guardian API exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    public function getProviderName(): string
    {
        return 'guardian';
    }

    public function normalizeArticle(array $rawArticle): array
    {
        $fields = $rawArticle['fields'] ?? [];
        
        return [
            'external_id' => $rawArticle['id'] ?? md5($rawArticle['webUrl'] ?? ''),
            'source' => $this->getProviderName(),
            'title' => $rawArticle['webTitle'] ?? '',
            'description' => $fields['trailText'] ?? $fields['standfirst'] ?? '',
            'content' => $fields['bodyText'] ?? $fields['body'] ?? '',
            'author' => $fields['byline'] ?? 'The Guardian',
            'category' => $rawArticle['sectionName'] ?? 'general',
            'url' => $rawArticle['webUrl'] ?? '',
            'image_url' => $fields['thumbnail'] ?? null,
            'published_at' => $rawArticle['webPublicationDate'] ?? now(),
        ];
    }
}