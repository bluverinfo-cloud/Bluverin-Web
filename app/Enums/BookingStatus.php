<?php

namespace App\Enums;

/**
 * BookingStatus Enum
 * Defines all valid booking statuses and valid transitions between them
 * Single source of truth for booking state machine
 * 
 * Valid state transitions:
 * pending → accepted OR canceled
 * accepted → ongoing OR canceled
 * ongoing → completed OR canceled
 * completed (terminal state)
 * canceled (terminal state)
 */
enum BookingStatus: string
{
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELED = 'canceled';

    /**
     * Get human-readable label
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::ACCEPTED => 'Accepted',
            self::ONGOING => 'Ongoing',
            self::COMPLETED => 'Completed',
            self::CANCELED => 'Canceled',
        };
    }

    /**
     * Get badge color for UI
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',      // Yellow
            self::ACCEPTED => 'info',        // Blue
            self::ONGOING => 'primary',      // Primary
            self::COMPLETED => 'success',    // Green
            self::CANCELED => 'danger',      // Red
        };
    }

    /**
     * Check if current status can transition to target status
     * 
     * @param BookingStatus $targetStatus
     * @return bool
     */
    public function canTransitionTo(BookingStatus $targetStatus): bool
    {
        // Can't transition to same status
        if ($this === $targetStatus) {
            return false;
        }

        return match ($this) {
            // From PENDING: can go to ACCEPTED or CANCELED
            self::PENDING => in_array($targetStatus, [self::ACCEPTED, self::CANCELED]),
            
            // From ACCEPTED: can go to ONGOING or CANCELED
            self::ACCEPTED => in_array($targetStatus, [self::ONGOING, self::CANCELED]),
            
            // From ONGOING: can go to COMPLETED or CANCELED
            self::ONGOING => in_array($targetStatus, [self::COMPLETED, self::CANCELED]),
            
            // Terminal states: cannot transition
            self::COMPLETED => false,
            self::CANCELED => false,
        };
    }

    /**
     * Get all valid next statuses from current status
     * 
     * @return array<self>
     */
    public function getValidNextStatuses(): array
    {
        return match ($this) {
            self::PENDING => [self::ACCEPTED, self::CANCELED],
            self::ACCEPTED => [self::ONGOING, self::CANCELED],
            self::ONGOING => [self::COMPLETED, self::CANCELED],
            self::COMPLETED => [],
            self::CANCELED => [],
        };
    }

    /**
     * Check if status is terminal (no further transitions allowed)
     */
    public function isTerminal(): bool
    {
        return in_array($this, [self::COMPLETED, self::CANCELED]);
    }

    /**
     * Check if status indicates booking is active
     */
    public function isActive(): bool
    {
        return in_array($this, [self::PENDING, self::ACCEPTED, self::ONGOING]);
    }

    /**
     * Check if status indicates booking is finalized
     */
    public function isFinalized(): bool
    {
        return in_array($this, [self::COMPLETED, self::CANCELED]);
    }

    /**
     * Get all available statuses
     * 
     * @return array<string>
     */
    public static function all(): array
    {
        return [
            self::PENDING->value,
            self::ACCEPTED->value,
            self::ONGOING->value,
            self::COMPLETED->value,
            self::CANCELED->value,
        ];
    }
}
