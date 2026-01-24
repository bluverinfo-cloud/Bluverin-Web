<?php

namespace App\Services;

use Modules\ProviderManagement\Entities\Provider;
use Illuminate\Database\Eloquent\Builder;

/**
 * BookingEligibilityService
 * Centralized service for all provider booking eligibility checks
 * Single source of truth for provider eligibility across the platform
 */
class BookingEligibilityService
{
    /**
     * Check if provider is eligible to receive bookings
     * 
     * @param Provider $provider
     * @param string|null $service_id
     * @return bool
     */
    public static function isProviderEligible(Provider $provider, ?string $service_id = null): bool
    {
        // Basic status checks
        if (!$provider->is_active || $provider->is_suspended || !$provider->service_availability) {
            return false;
        }

        // Approval check
        if (!$provider->is_approved) {
            return false;
        }

        // Active subscription check
        if (!self::hasActiveSubscription($provider)) {
            return false;
        }

        // Booking capacity check
        if (!self::hasBookingCapacity($provider)) {
            return false;
        }

        // Service-specific check if provided
        if ($service_id && !self::hasServiceSubscription($provider, $service_id)) {
            return false;
        }

        return true;
    }

    /**
     * Get all eligible providers for a zone and category
     * Optimized query - single query with proper eager loading
     * 
     * @param string $zone_id
     * @param string|null $category_id
     * @param array $filters ['rating' => 4.5, 'sort_by' => 'popular']
     * @return Builder
     */
    public static function getEligibleProviders(
        string $zone_id,
        ?string $category_id = null,
        array $filters = []
    ): Builder {
        return Provider::query()
            // Basic eligibility filters
            ->where('zone_id', $zone_id)
            ->where('is_active', 1)
            ->where('is_approved', 1)
            ->where('is_suspended', 0)
            ->where('service_availability', 1)
            
            // Has active package subscription
            ->whereHas('package_subscribers', fn($q) =>
                $q->where('is_canceled', 0)
            )
            
            // Filter by category if provided
            ->when($category_id, fn($q) =>
                $q->whereHas('subscribed_services', fn($sub) =>
                    $sub->where('category_id', $category_id)
                )
            )
            
            // Filter by rating if provided
            ->when(isset($filters['rating']), fn($q) =>
                $q->where('avg_rating', '>=', $filters['rating'])
            )
            
            // Apply sorting
            ->when(isset($filters['sort_by']), function ($q) use ($filters) {
                match ($filters['sort_by']) {
                    'asc' => $q->orderBy('company_name', 'asc'),
                    'desc' => $q->orderBy('company_name', 'desc'),
                    'popular' => $q->orderBy('avg_rating', 'desc'),
                    default => $q->latest(),
                };
            }, fn($q) => $q->latest());
    }

    /**
     * Check if provider has active package subscription
     * Uses cache for performance
     * 
     * @param Provider $provider
     * @return bool
     */
    private static function hasActiveSubscription(Provider $provider): bool
    {
        return $provider->package_subscribers()
            ->where('is_canceled', 0)
            ->exists();
    }

    /**
     * Check if provider has available booking capacity
     * 
     * @param Provider $provider
     * @return bool
     */
    private static function hasBookingCapacity(Provider $provider): bool
    {
        // Get booking info from cache
        $bookingInfo = CacheService::getProviderBookingInfo($provider->id);
        
        if (!$bookingInfo['has_active_package']) {
            return false;
        }

        // Check if pending bookings exceed limit
        return $bookingInfo['pending_count'] < $bookingInfo['booking_limit'];
    }

    /**
     * Check if provider has subscribed to specific service
     * 
     * @param Provider $provider
     * @param string $service_id
     * @return bool
     */
    private static function hasServiceSubscription(Provider $provider, string $service_id): bool
    {
        return $provider->subscribed_services()
            ->where('service_id', $service_id)
            ->exists();
    }

    /**
     * Get detailed eligibility info for debugging/admin
     * 
     * @param Provider $provider
     * @return array
     */
    public static function getEligibilityDetails(Provider $provider): array
    {
        return [
            'is_active' => $provider->is_active,
            'is_approved' => $provider->is_approved,
            'is_suspended' => $provider->is_suspended,
            'service_availability' => $provider->service_availability,
            'has_active_subscription' => self::hasActiveSubscription($provider),
            'has_booking_capacity' => self::hasBookingCapacity($provider),
            'is_eligible' => self::isProviderEligible($provider),
        ];
    }
}
