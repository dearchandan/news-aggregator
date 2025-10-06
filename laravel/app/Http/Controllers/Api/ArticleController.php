<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleFilterRequest;
use App\Http\Resources\ArticleResource;
use App\Services\NewsAggregatorService;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    public function __construct(
        private NewsAggregatorService $newsService
    ) {}

    /**
     * Get paginated articles with optional filters
     */
    public function index(ArticleFilterRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $perPage = $request->input('per_page', 15);

        $articles = $this->newsService->getArticles($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => ArticleResource::collection($articles->items()),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total(),
            ],
        ]);
    }

    /**
     * Get personalized articles based on user preferences
     */
    public function personalized(): JsonResponse
    {
        $user = auth()->user();
        
        if (!$user || !$user->preferences) {
            return response()->json([
                'success' => false,
                'message' => 'User preferences not found',
            ], 404);
        }

        $preferences = [
            'preferred_sources' => $user->preferences->preferred_sources,
            'preferred_categories' => $user->preferences->preferred_categories,
            'preferred_authors' => $user->preferences->preferred_authors,
        ];

        $perPage = request()->input('per_page', 15);
        $articles = $this->newsService->getPersonalizedArticles($preferences, $perPage);

        return response()->json([
            'success' => true,
            'data' => ArticleResource::collection($articles->items()),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total(),
            ],
        ]);
    }

    /**
     * Get available filter options
     */
    public function metadata(): JsonResponse
    {
        $metadata = $this->newsService->getMetadata();

        return response()->json([
            'success' => true,
            'data' => $metadata,
        ]);
    }

    /**
     * Search articles
     */
    public function search(ArticleFilterRequest $request): JsonResponse
    {
        return $this->index($request);
    }
}