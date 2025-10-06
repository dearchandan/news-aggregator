<?php

namespace App\Services\NewsProviders;

use App\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsApiProvider implements NewsProviderInterface
{
    private string $apiKey;
    // private string $baseUrl = 'https://newsapi.org/v2';
    private string $baseUrl = 'https://newsapi.org/v2';

    public function __construct()
    {
        $this->apiKey = config('services.newsapi.key');
    }

    public function fetchArticles(?string $category = null, ?string $query = null): array
    {
        try {
            $params = [
                'apiKey' => $this->apiKey,
                'language' => 'en',
                'pageSize' => 100,
            ];

            if ($category) {
                $params['category'] = $category;
            }

            if ($query) {
                $params['q'] = $query;
            }

            // $endpoint = $category ? '/top-headlines&country=us' : '/everything';
            $endpoint = '/top-headlines?country=us';
            
            $response = Http::get($this->baseUrl . $endpoint, $params);

            if ($response->successful()) {
                $data = $response->json();
                return $data['articles'] ?? [];
            }

            Log::error('NewsAPI fetch failed', ['status' => $response->status()]);
            return [];
        } catch (\Exception $e) {
            Log::error('NewsAPI exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    public function getProviderName(): string
    {
        return 'newsapi';
    }

    public function normalizeArticle(array $rawArticle): array
    {
        return [
            'external_id' => md5($rawArticle['url'] ?? ''),
            'source' => $this->getProviderName(),
            'title' => $rawArticle['title'] ?? '',
            'description' => $rawArticle['description'] ?? '',
            'content' => $rawArticle['content'] ?? '',
            'author' => $rawArticle['author'] ?? 'Unknown',
            'category' => $rawArticle['category'] ?? 'general',
            'url' => $rawArticle['url'] ?? '',
            'image_url' => $rawArticle['urlToImage'] ?? null,
            'published_at' => $rawArticle['publishedAt'] ?? now(),
        ];
    }
}