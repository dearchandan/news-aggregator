<?php

namespace App\Services;

use App\Contracts\NewsProviderInterface;
use App\Repositories\ArticleRepository;
use Illuminate\Support\Facades\Log;

class NewsAggregatorService
{
    private array $providers = [];

    public function __construct(
        private ArticleRepository $articleRepository
    ) {}

    public function registerProvider(NewsProviderInterface $provider): void
    {
        $this->providers[] = $provider;
    }

    public function aggregateArticles(?string $category = null, ?string $query = null): array
    {
        $stats = [
            'total_fetched' => 0,
            'total_saved' => 0,
            'providers' => [],
        ];

        foreach ($this->providers as $provider) {
            $providerStats = $this->fetchFromProvider($provider, $category, $query);
            $stats['total_fetched'] += $providerStats['fetched'];
            $stats['total_saved'] += $providerStats['saved'];
            $stats['providers'][$provider->getProviderName()] = $providerStats;
        }

        return $stats;
    }

    private function fetchFromProvider(
        NewsProviderInterface $provider,
        ?string $category,
        ?string $query
    ): array {
        $stats = ['fetched' => 0, 'saved' => 0, 'errors' => 0];

        try {
            $articles = $provider->fetchArticles($category, $query);
            $stats['fetched'] = count($articles);

            foreach ($articles as $rawArticle) {
                try {
                    $normalized = $provider->normalizeArticle($rawArticle);
                    
                    if ($this->isValidArticle($normalized)) {
                        $this->articleRepository->updateOrCreate(
                            ['external_id' => $normalized['external_id']],
                            $normalized
                        );
                        $stats['saved']++;
                    }
                } catch (\Exception $e) {
                    $stats['errors']++;
                    Log::warning('Failed to save article', [
                        'provider' => $provider->getProviderName(),
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Provider fetch failed', [
                'provider' => $provider->getProviderName(),
                'error' => $e->getMessage(),
            ]);
        }

        return $stats;
    }

    private function isValidArticle(array $article): bool
    {
        return !empty($article['title']) 
            && !empty($article['url']) 
            && !empty($article['external_id']);
    }

    public function getArticles(array $filters, int $perPage = 15)
    {
        return $this->articleRepository->getFiltered($filters, $perPage);
    }

    public function getPersonalizedArticles(array $preferences, int $perPage = 15)
    {
        return $this->articleRepository->getPersonalized($preferences, $perPage);
    }

    public function getMetadata(): array
    {
        return [
            'sources' => $this->articleRepository->getAvailableSources(),
            'categories' => $this->articleRepository->getAvailableCategories(),
            'authors' => $this->articleRepository->getAvailableAuthors(),
        ];
    }

    public function cleanupOldArticles(int $days = 30): int
    {
        return $this->articleRepository->deleteOlderThan($days);
    }
}