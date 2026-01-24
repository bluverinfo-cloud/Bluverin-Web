<?php

namespace Modules\BookingModule\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Booking Resource - Minimal data for listing views
 * Used for booking list endpoints
 */
class BookingListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_code' => $this->booking_code ?? '',
            'customer' => [
                'id' => $this->customer?->id,
                'first_name' => $this->customer?->first_name,
                'last_name' => $this->customer?->last_name,
                'phone' => $this->customer?->phone,
            ],
            'provider' => [
                'id' => $this->provider?->id,
                'company_name' => $this->provider?->company_name,
            ],
            'booking_status' => $this->booking_status,
            'total_order_amount' => $this->total_order_amount,
            'is_paid' => $this->is_paid,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
