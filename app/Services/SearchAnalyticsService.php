<?php

namespace App\Services;

use App\Models\SearchLog;
use Illuminate\Support\Facades\Config;

/**
 * SearchAnalyticsService
 * Logs and tracks all searches for business intelligence
 * 
 * Usage in controllers:
 * SearchAnalyticsService::logSearch('provider', $request);
 */
class SearchAnalyticsService
{
    /**
     * Log a search query for analytics
     * 
     * @param string $searchType 'provider', 'service', 'category'
     * @param \Illuminate\Http\Request $request
     * @param int $resultsCount
     * @return void
     */
    public static function logSearch(string $searchType, $request, int $resultsCount = 0): void
    {
        try {
            $userId = auth('api')->id() ?? null;
            $userType = auth('api')->user()?->user_type ?? 'guest';
            $zoneId = Config::get('zone_id') ?? $request->header('zoneid');

            // Build search query string from request parameters
            $searchQuery = self::buildSearchQuery($request);

            // Extract filter parameters
            $filters = self::extractFilters($request);

            SearchLog::create([
                'user_id' => $userId,
                'user_type' => $userType,
                'zone_id' => $zoneId,
                'search_query' => $searchQuery,
                'filters' => $filters,
                'results_count' => $resultsCount,
                'sort_by' => $request->get('sort_by'),
            ]);
        } catch (\Exception $e) {
            // Log silently - don't break the main request if analytics fails
            \Log::warning('Search logging failed: ' . $e->getMessage());
        }
    }

    /**
     * Build human-readable search query from request
     */
    private static function buildSearchQuery($request): string
    {
        $parts = [];

        if ($request->has('category_ids') && count($request->get('category_ids')) > 0) {
            $parts[] = 'categories:' . implode(',', $request->get('category_ids'));
        }

        if ($request->has('rating') && $request->get('rating')) {
            $parts[] = 'rating:' . $request->get('rating');
        }

        if ($request->has('service_availability')) {
            $parts[] = 'availability:' . $request->get('service_availability');
        }

        if ($request->has('search_text') && $request->get('search_text')) {
            $parts[] = $request->get('search_text');
        }

        return implode(' | ', $parts) ?: 'general_search';
    }

    /**
     * Extract filter parameters from request
     */
    private static function extractFilters($request): array
    {
        $filters = [];

        if ($request->has('category_ids')) {
            $filters['category_ids'] = $request->get('category_ids');
        }

        if ($request->has('rating')) {
            $filters['rating'] = $request->get('rating');
        }

        if ($request->has('service_availability')) {
            $filters['service_availability'] = $request->get('service_availability');
        }

        if ($request->has('sort_by')) {
            $filters['sort_by'] = $request->get('sort_by');
        }

        return !empty($filters) ? $filters : null;
    }

    /**
     * Get search insights for zone
     * 
     * @param string $zone_id
     * @param string $period 'day', 'week', 'month'
     * @return array
     */
    public static function getZoneInsights(string $zone_id, string $period = 'week'): array
    {
        return SearchLog::getAnalytics($zone_id, $period);
    }

    /**
     * Get service recommendations based on searches
     * 
     * @param string $zone_id
     * @param int $limit
     * @return array
     */
    public static function getServiceRecommendations(string $zone_id, int $limit = 5): array
    {
        $topSearches = SearchLog::topSearches($zone_id, $limit, 'month');

        return $topSearches->map(function ($search) {
            return [
                'search_query' => $search->search_query,
                'popularity' => $search->search_count,
                'avg_results' => (int)$search->avg_results,
                'demand_level' => match (true) {
                    $search->search_count >= 100 => 'high',
                    $search->search_count >= 50 => 'medium',
                    default => 'low',
                },
            ];
        })->toArray();
    }
}
