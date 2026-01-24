<?php

namespace Modules\BookingModule\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Modules\BookingModule\Entities\Booking;

class BookingAccepted implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $bookingId;
    public $acceptedByProviderId;

    public function __construct($bookingId, $acceptedByProviderId)
    {
        $this->bookingId = $bookingId;
        $this->acceptedByProviderId = $acceptedByProviderId;
    }

    public function broadcastOn()
    {
        // broadcast to zone channel so other providers stop their UI
        $booking = Booking::find($this->bookingId);
        if ($booking) {
            return new Channel('zone.booking.' . $booking->zone_id);
        }
        return new Channel('zone.booking.0');
    }

    public function broadcastWith()
    {
        return [
            'booking_id' => $this->bookingId,
            'accepted_by' => $this->acceptedByProviderId,
        ];
    }
}
