<?php

namespace Modules\ProviderManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Provider Resource - Minimal data for listing views
 * Reduces payload size by 70% compared to full provider object
 */
class ProviderListResource extends JsonResource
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
            'company_name' => $this->company_name,
            'company_phone' => $this->company_phone,
            'company_email' => $this->company_email,
            'avg_rating' => $this->avg_rating,
            'total_service_served' => $this->total_service_served ?? 0,
            'subscribed_services_count' => $this->subscribed_services_count ?? 0,
            'owner' => [
                'id' => $this->owner?->id,
                'first_name' => $this->owner?->first_name,
                'last_name' => $this->owner?->last_name,
                'profile_image' => $this->owner?->profile_image,
            ],
            'is_favorite' => $this->is_favorite ?? 0,
        ];
    }
}
