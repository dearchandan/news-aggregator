<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleRepository
{
    public function __construct(
        private Article $model
    ) {}

    public function create(array $data): Article
    {
        return $this->model->create($data);
    }

    public function updateOrCreate(array $attributes, array $values): Article
    {
        return $this->model->updateOrCreate($attributes, $values);
    }

    public function findByExternalId(string $externalId): ?Article
    {
        return $this->model->where('external_id', $externalId)->first();
    }

    public function getFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        $query->search($filters['search'] ?? null)
              ->filterBySource($filters['sources'] ?? null)
              ->filterByCategory($filters['categories'] ?? null)
              ->filterByAuthor($filters['authors'] ?? null)
              ->filterByDateRange($filters['from'] ?? null, $filters['to'] ?? null);

        return $query->latest('published_at')->paginate($perPage);
    }

    public function getPersonalized(array $preferences, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (!empty($preferences['preferred_sources'])) {
            $query->whereIn('source', $preferences['preferred_sources']);
        }

        if (!empty($preferences['preferred_categories'])) {
            $query->whereIn('category', $preferences['preferred_categories']);
        }

        if (!empty($preferences['preferred_authors'])) {
            $query->whereIn('author', $preferences['preferred_authors']);
        }

        return $query->latest('published_at')->paginate($perPage);
    }

    public function getAvailableSources()
    {
        return $this->model->select('source')
            ->distinct()
            ->pluck('source');
    }

    public function getAvailableCategories()
    {
        return $this->model->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');
    }

    public function getAvailableAuthors()
    {
        return $this->model->select('author')
            ->distinct()
            ->whereNotNull('author')
            ->limit(100)
            ->pluck('author');
    }

    public function deleteOlderThan(int $days): int
    {
        return $this->model->where('published_at', '<', now()->subDays($days))->delete();
    }
}