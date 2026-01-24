<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * SearchLog Model
 * Tracks all provider searches for analytics and business intelligence
 * 
 * Usage: Understand what customers search for, optimize service offerings
 * Identify high-demand services, improve search rankings
 */
class SearchLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_type',
        'zone_id',
        'search_query',
        'filters',
        'results_count',
        'sort_by',
    ];

    protected $casts = [
        'filters' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who performed the search
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Get top searches for a zone in time period
     * 
     * @param string $zone_id
     * @param int $limit
     * @param string $period 'day', 'week', 'month'
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function topSearches(string $zone_id, int $limit = 10, string $period = 'week')
    {
        $date = match ($period) {
            'day' => now()->subDay(),
            'week' => now()->subWeek(),
            'month' => now()->subMonth(),
            default => now()->subWeek(),
        };

        return self::where('zone_id', $zone_id)
            ->where('created_at', '>=', $date)
            ->groupBy('search_query')
            ->selectRaw('search_query, COUNT(*) as search_count, AVG(results_count) as avg_results')
            ->orderBy('search_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get search analytics for business insights
     * 
     * @param string $zone_id
     * @param string $period 'day', 'week', 'month'
     * @return array
     */
    public static function getAnalytics(string $zone_id, string $period = 'week'): array
    {
        $date = match ($period) {
            'day' => now()->subDay(),
            'week' => now()->subWeek(),
            'month' => now()->subMonth(),
            default => now()->subWeek(),
        };

        $logs = self::where('zone_id', $zone_id)
            ->where('created_at', '>=', $date)
            ->get();

        return [
            'total_searches' => $logs->count(),
            'unique_searches' => $logs->pluck('search_query')->unique()->count(),
            'avg_results_per_search' => (int)$logs->avg('results_count'),
            'no_results_count' => $logs->where('results_count', 0)->count(),
            'zero_result_rate' => $logs->count() > 0 
                ? round(($logs->where('results_count', 0)->count() / $logs->count()) * 100, 2)
                : 0,
            'top_searches' => self::topSearches($zone_id, 5, $period),
            'popular_filters' => self::getPopularFilters($zone_id, $period),
        ];
    }

    /**
     * Get most used filters for analytics
     */
    private static function getPopularFilters(string $zone_id, string $period = 'week'): array
    {
        $date = match ($period) {
            'day' => now()->subDay(),
            'week' => now()->subWeek(),
            'month' => now()->subMonth(),
            default => now()->subWeek(),
        };

        return self::where('zone_id', $zone_id)
            ->where('created_at', '>=', $date)
            ->whereNotNull('filters')
            ->get()
            ->pluck('filters')
            ->flatten()
            ->groupBy(fn($item, $key) => $key)
            ->map(fn($items) => $items->count())
            ->sortDesc()
            ->toArray();
    }
}
