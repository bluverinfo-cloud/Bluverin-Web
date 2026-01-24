<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Modules\BookingModule\Entities\Booking;
use Modules\CategoryManagement\Entities\Category;
use Modules\ProviderManagement\Entities\Provider;

/**
 * CacheService
 * Centralized cache management for frequently accessed data
 */
class CacheService
{
    const CACHE_TTL = 3600; // 1 hour default TTL

    /**
     * Get cached business settings or fetch from database
     * @return array
     */
    public static function getBusinessSettings(): array
    {
        return Cache::remember('business_settings', self::CACHE_TTL, function () {
            return \Modules\BusinessSettingsModule\Entities\BusinessSetting::where('settings_type', 'booking_setup')
                ->pluck('live_values', 'key')
                ->toArray();
        });
    }

    /**
     * Get cached zones or fetch from database
     * @param int|null $status
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getZones(?int $status = null)
    {
        $key = $status ? "zones_status_{$status}" : 'all_zones';
        
        return Cache::remember($key, self::CACHE_TTL, function () use ($status) {
            $query = \Modules\ZoneManagement\Entities\Zone::query();
            
            if ($status !== null) {
                $query->where('is_active', $status);
            }
            
            return $query->get();
        });
    }

    /**
     * Get cached categories or fetch from database
     * @param bool $activeOnly
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getCategories(bool $activeOnly = true)
    {
        $key = $activeOnly ? 'categories_active' : 'categories_all';
        
        return Cache::remember($key, self::CACHE_TTL, function () use ($activeOnly) {
            $query = Category::with('subcategories');
            
            if ($activeOnly) {
                $query->where('is_active', 1);
            }
            
            return $query->get();
        });
    }

    /**
     * Get provider booking capacity info (with cache)
     * @param string $provider_id
     * @return array
     */
    public static function getProviderBookingInfo(string $provider_id): array
    {
        $cacheKey = "provider_booking_info_{$provider_id}";
        
        return Cache::remember($cacheKey, 600, function () use ($provider_id) { // 10 min TTL for booking info
            $provider = Provider::with('package_subscribers')->find($provider_id);
            
            if (!$provider) {
                return ['has_active_package' => false, 'booking_limit' => 0, 'pending_count' => 0];
            }
            
            $pendingCount = Booking::where('provider_id', $provider_id)
                ->where('booking_status', 'pending')
                ->count();
            
            $hasActivePackage = $provider->package_subscribers()
                ->where('is_canceled', 0)
                ->exists();
            
            return [
                'has_active_package' => $hasActivePackage,
                'booking_limit' => 100, // Default or from package
                'pending_count' => $pendingCount,
            ];
        });
    }

    /**
     * Get provider specific config (cached)
     * @param string $key
     * @param string $settings_type
     * @param string|int $provider_id
     * @return \Modules\ProviderManagement\Entities\ProviderSetting|null
     */
    public static function getProviderConfig(string $key, string $settings_type, $provider_id)
    {
        $cacheKey = "provider_config_{$provider_id}_{$settings_type}_{$key}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($key, $settings_type, $provider_id) {
            return \Modules\ProviderManagement\Entities\ProviderSetting::where('key_name', $key)
                ->where('settings_type', $settings_type)
                ->where('provider_id', $provider_id)
                ->first();
        });
    }

    /**
     * Get a business setting (cached)
     * @param string $key
     * @param string $settings_type
     * @return \Modules\BusinessSettingsModule\Entities\BusinessSettings|null
     */
    public static function getBusinessSetting(string $key, string $settings_type)
    {
        $cacheKey = "business_setting_{$settings_type}_{$key}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($key, $settings_type) {
            return \Modules\BusinessSettingsModule\Entities\BusinessSettings::where('key_name', $key)
                ->where('settings_type', $settings_type)
                ->first();
        });
    }

    /**
     * Invalidate cache for a specific key
     * @param string $key
     * @return void
     */
    public static function invalidate(string $key): void
    {
        Cache::forget($key);
    }

    /**
     * Invalidate business settings cache
     * @return void
     */
    public static function invalidateBusinessSettings(): void
    {
        self::invalidate('business_settings');
    }

    /**
     * Invalidate zone cache
     * @param int|null $status
     * @return void
     */
    public static function invalidateZones(?int $status = null): void
    {
        if ($status === null) {
            self::invalidate('all_zones');
        } else {
            self::invalidate("zones_status_{$status}");
        }
    }

    /**
     * Invalidate categories cache
     * @return void
     */
    public static function invalidateCategories(): void
    {
        self::invalidate('categories_active');
        self::invalidate('categories_all');
    }

    /**
     * Invalidate provider booking info cache
     * @param string $provider_id
     * @return void
     */
    public static function invalidateProviderBookingInfo(string $provider_id): void
    {
        self::invalidate("provider_booking_info_{$provider_id}");
    }

    /**
     * Clear all cache (use sparingly)
     * @return void
     */
    public static function clearAll(): void
    {
        Cache::flush();
    }
}
