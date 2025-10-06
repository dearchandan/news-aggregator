<?php

namespace App\Contracts;

interface NewsProviderInterface
{
    /**
     * Fetch articles from the news provider
     */
    public function fetchArticles(?string $category = null, ?string $query = null): array;

    /**
     * Get the provider name
     */
    public function getProviderName(): string;

    /**
     * Normalize article data to standard format
     */
    public function normalizeArticle(array $rawArticle): array;
}