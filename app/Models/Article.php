<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Article extends Model
{
    protected $fillable = [
        'external_id',
        'source',
        'title',
        'description',
        'content',
        'author',
        'category',
        'url',
        'image_url',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (!$keyword) {
            return $query;
        }

        return $query->whereFullText(['title', 'description', 'content'], $keyword);
    }

    public function scopeFilterBySource(Builder $query, array|string|null $sources): Builder
    {
        if (!$sources) {
            return $query;
        }

        $sources = is_array($sources) ? $sources : [$sources];
        return $query->whereIn('source', $sources);
    }

    public function scopeFilterByCategory(Builder $query, array|string|null $categories): Builder
    {
        if (!$categories) {
            return $query;
        }

        $categories = is_array($categories) ? $categories : [$categories];
        return $query->whereIn('category', $categories);
    }

    public function scopeFilterByAuthor(Builder $query, array|string|null $authors): Builder
    {
        if (!$authors) {
            return $query;
        }

        $authors = is_array($authors) ? $authors : [$authors];
        return $query->whereIn('author', $authors);
    }

    public function scopeFilterByDateRange(Builder $query, ?string $from, ?string $to): Builder
    {
        if ($from) {
            $query->where('published_at', '>=', $from);
        }

        if ($to) {
            $query->where('published_at', '<=', $to);
        }

        return $query;
    }
}