<?php

namespace Modules\BookingModule\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Modules\BookingModule\Entities\Booking;

class BookingRequested implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function broadcastOn()
    {
        return new Channel('zone.booking.' . $this->booking->zone_id);
    }

    public function broadcastWith()
    {
        $booking = $this->booking->loadMissing(['detail', 'customer']);
        return [
            'id' => $booking->id,
            'readable_id' => $booking->readable_id,
            'zone_id' => $booking->zone_id,
            'total_booking_amount' => $booking->total_booking_amount,
            'service_schedule' => $booking->service_schedule,
            'details' => $booking->detail->map(function ($d) {
                return ['service_name' => $d->service_name, 'quantity' => $d->quantity, 'total_cost' => $d->total_cost];
            }),
        ];
    }
}
