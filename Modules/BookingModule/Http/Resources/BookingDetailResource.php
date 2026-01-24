<?php

namespace Modules\BookingModule\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Booking Detail Resource - Full data for detail views
 * Used for booking detail/show endpoints
 */
class BookingDetailResource extends JsonResource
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
                'email' => $this->customer?->email,
            ],
            'provider' => [
                'id' => $this->provider?->id,
                'company_name' => $this->provider?->company_name,
                'company_phone' => $this->provider?->company_phone,
            ],
            'booking_status' => $this->booking_status,
            'total_order_amount' => $this->total_order_amount,
            'is_paid' => $this->is_paid,
            'payment_method' => $this->payment_method,
            'zone_id' => $this->zone_id,
            'service_address' => [
                'address' => $this->service_address?->address,
                'latitude' => $this->service_address?->latitude,
                'longitude' => $this->service_address?->longitude,
            ],
            'booking_details' => $this->detail?->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'service_id' => $detail->service_id,
                    'service_name' => $detail->service?->name,
                    'quantity' => $detail->quantity,
                    'unit_cost' => $detail->unit_cost,
                    'total_cost' => $detail->total_cost,
                ];
            }),
            'schedule_histories' => $this->schedule_histories?->map(function ($history) {
                return [
                    'id' => $history->id,
                    'status' => $history->status,
                    'created_at' => $history->created_at?->format('Y-m-d H:i:s'),
                ];
            }),
            'status_histories' => $this->status_histories?->map(function ($history) {
                return [
                    'id' => $history->id,
                    'previous_status' => $history->previous_status,
                    'new_status' => $history->new_status,
                    'created_at' => $history->created_at?->format('Y-m-d H:i:s'),
                ];
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
