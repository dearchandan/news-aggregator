<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePreferencesRequest;
use App\Models\UserPreference;
use Illuminate\Http\JsonResponse;

class UserPreferenceController extends Controller
{
    /**
     * Get user preferences
     */
    public function show(): JsonResponse
    {
        $user = auth()->user();
        $preferences = $user->preferences;

        if (!$preferences) {
            return response()->json([
                'success' => true,
                'data' => [
                    'preferred_sources' => [],
                    'preferred_categories' => [],
                    'preferred_authors' => [],
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'preferred_sources' => $preferences->preferred_sources ?? [],
                'preferred_categories' => $preferences->preferred_categories ?? [],
                'preferred_authors' => $preferences->preferred_authors ?? [],
            ],
        ]);
    }

    /**
     * Update user preferences
     */
    public function update(UpdatePreferencesRequest $request): JsonResponse
    {
        $user = auth()->user();
        $data = $request->validated();

        $preferences = UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully',
            'data' => [
                'preferred_sources' => $preferences->preferred_sources ?? [],
                'preferred_categories' => $preferences->preferred_categories ?? [],
                'preferred_authors' => $preferences->preferred_authors ?? [],
            ],
        ]);
    }
}