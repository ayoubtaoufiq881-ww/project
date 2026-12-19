<?php

namespace App\services;

use App\Models\Book;
use App\Models\User;

class RecommendationService
{
    public function getRecommendationsForUser(User $user, $limit = 6)
    {
        $interactedBookIds = $user->interactions
            ->pluck('book_id')
            ->unique()
            ->values()
            ->toArray();

        if (empty($interactedBookIds)) {
            return Book::withCount('interactions')
                ->orderByDesc('interactions_count')
                ->take($limit)
                ->get();
        }

        $favoriteCategoryIds = Book::whereIn('id', $interactedBookIds)
            ->pluck('category_id')
            ->unique();

        $recommendations = Book::whereIn('category_id', $favoriteCategoryIds)
            ->whereNotIn('id', $interactedBookIds)
            ->withCount('interactions')
            ->orderByDesc('interactions_count')
            ->take($limit)
            ->get();

        if ($recommendations->count() < $limit) {
            $excludedIds = array_merge(
                $interactedBookIds,
                $recommendations->pluck('id')->toArray()
            );

            $fallback = Book::whereNotIn('id', $excludedIds)
                ->withCount('interactions')
                ->orderByDesc('interactions_count')
                ->take($limit - $recommendations->count())
                ->get();

            $recommendations = $recommendations->merge($fallback);
        }

        return $recommendations;
    }
}