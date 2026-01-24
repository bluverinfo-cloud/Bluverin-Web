<?php

namespace App\Services;

use App\Enums\BookingStatus;
use Modules\BookingModule\Entities\Booking;
use Exception;

/**
 * BookingStateService
 * Manages safe booking state transitions with validation
 * Prevents invalid state transitions and maintains data integrity
 */
class BookingStateService
{
    /**
     * Safely transition booking to new status with validation
     * 
     * @param Booking $booking
     * @param string|BookingStatus $newStatus
     * @return bool
     * @throws Exception
     */
    public static function transitionTo(Booking $booking, string|BookingStatus $newStatus): bool
    {
        // Convert string to enum if needed
        if (is_string($newStatus)) {
            $newStatus = BookingStatus::tryFrom($newStatus);
            if (!$newStatus) {
                throw new Exception("Invalid booking status: {$newStatus}");
            }
        }

        $currentStatus = BookingStatus::from($booking->booking_status);

        // Validate transition is allowed
        if (!$currentStatus->canTransitionTo($newStatus)) {
            throw new Exception(
                "Invalid status transition: {$currentStatus->label()} → {$newStatus->label()}"
            );
        }

        // Record status history before updating
        if (method_exists($booking, 'status_histories')) {
            $booking->status_histories()->create([
                'previous_status' => $booking->booking_status,
                'new_status' => $newStatus->value,
                'reason' => request('reason') ?? null,
                'changed_by' => auth('api')?->id() ?? null,
            ]);
        }

        // Update booking status
        $booking->update(['booking_status' => $newStatus->value]);

        // Trigger state-specific actions
        self::executeStateActions($booking, $newStatus);

        return true;
    }

    /**
     * Execute business logic specific to the new status
     * 
     * @param Booking $booking
     * @param BookingStatus $status
     */
    private static function executeStateActions(Booking $booking, BookingStatus $status): void
    {
        match ($status) {
            BookingStatus::ACCEPTED => self::onAccepted($booking),
            BookingStatus::ONGOING => self::onOngoing($booking),
            BookingStatus::COMPLETED => self::onCompleted($booking),
            BookingStatus::CANCELED => self::onCanceled($booking),
            default => null,
        };
    }

    /**
     * Actions when booking is accepted by provider
     */
    private static function onAccepted(Booking $booking): void
    {
        // Send notification to customer
        if (method_exists($booking, 'customer')) {
            // notification_system()->notify($booking->customer, 'booking_accepted', ['booking' => $booking]);
        }

        // Clear provider booking cache
        CacheService::invalidateProviderBookingInfo($booking->provider_id);
    }

    /**
     * Actions when booking is started (ongoing)
     */
    private static function onOngoing(Booking $booking): void
    {
        // Update started_at timestamp
        if (!$booking->started_at) {
            $booking->update(['started_at' => now()]);
        }

        // Notify customer that service is starting
        // notification_system()->notify($booking->customer, 'booking_started', ['booking' => $booking]);
    }

    /**
     * Actions when booking is completed
     */
    private static function onCompleted(Booking $booking): void
    {
        // Mark payment as confirmed if not paid
        if (!$booking->is_paid) {
            $booking->update([
                'is_paid' => 1,
                'completed_at' => now(),
            ]);
        }

        // Notify customer to leave review
        // notification_system()->notify($booking->customer, 'booking_completed', ['booking' => $booking]);

        // Clear provider cache
        CacheService::invalidateProviderBookingInfo($booking->provider_id);
    }

    /**
     * Actions when booking is canceled
     */
    private static function onCanceled(Booking $booking): void
    {
        // Process refund if payment was made
        if ($booking->is_paid) {
            // refund_system()->refund($booking, request('reason') ?? 'Customer canceled');
        }

        // Notify both parties
        // notification_system()->notify($booking->customer, 'booking_canceled', ['booking' => $booking]);
        // notification_system()->notify($booking->provider, 'booking_canceled', ['booking' => $booking]);

        // Clear provider cache
        CacheService::invalidateProviderBookingInfo($booking->provider_id);
    }

    /**
     * Get valid next statuses for a booking
     * 
     * @param Booking $booking
     * @return array<BookingStatus>
     */
    public static function getValidNextStatuses(Booking $booking): array
    {
        $currentStatus = BookingStatus::from($booking->booking_status);
        return $currentStatus->getValidNextStatuses();
    }

    /**
     * Check if booking can transition to given status
     * 
     * @param Booking $booking
     * @param string|BookingStatus $newStatus
     * @return bool
     */
    public static function canTransitionTo(Booking $booking, string|BookingStatus $newStatus): bool
    {
        if (is_string($newStatus)) {
            $newStatus = BookingStatus::tryFrom($newStatus);
        }

        if (!$newStatus) {
            return false;
        }

        $currentStatus = BookingStatus::from($booking->booking_status);
        return $currentStatus->canTransitionTo($newStatus);
    }

    /**
     * Get all valid statuses
     * 
     * @return array<string>
     */
    public static function getAllStatuses(): array
    {
        return BookingStatus::all();
    }
}
