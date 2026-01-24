<?php

namespace App\Traits;

/**
 * ProfileCompletionTrait
 * Automatically tracks and updates provider profile completion status
 * Use in Provider model to maintain profile_completion_percentage
 */
trait ProfileCompletionTrait
{
    /**
     * Calculate and update provider profile completion
     * Call this method whenever provider profile is updated
     */
    public function updateProfileCompletion(): void
    {
        $completion = [
            'basic_info' => $this->hasBasicInfo(),
            'documents' => $this->hasDocuments(),
            'bank_details' => $this->hasBankDetails(),
            'services' => $this->hasServices(),
            'schedule' => $this->hasSchedule(),
        ];

        $completedItems = collect($completion)->filter(fn($value) => $value === true)->count();
        $totalItems = count($completion);
        $percentage = ($completedItems / $totalItems) * 100;

        // Update without firing model events to avoid recursion
        static::withoutEvents(function () use ($completion, $percentage) {
            $this->update([
                'profile_completion' => $completion,
                'profile_completion_percentage' => (int)$percentage,
            ]);
        });
    }

    /**
     * Check if basic info is complete
     */
    private function hasBasicInfo(): bool
    {
        return !empty($this->company_name) 
            && !empty($this->company_phone)
            && !empty($this->company_email);
    }

    /**
     * Check if documents are uploaded
     */
    private function hasDocuments(): bool
    {
        return method_exists($this, 'documents') 
            && $this->documents()->count() > 0;
    }

    /**
     * Check if bank details are filled
     */
    private function hasBankDetails(): bool
    {
        return !empty($this->bank_account) 
            && !empty($this->bank_name)
            && !empty($this->bank_holder_name);
    }

    /**
     * Check if services are subscribed
     */
    private function hasServices(): bool
    {
        return method_exists($this, 'subscribed_services')
            && $this->subscribed_services()->count() > 0;
    }

    /**
     * Check if schedule is set
     */
    private function hasSchedule(): bool
    {
        return method_exists($this, 'schedules')
            && $this->schedules()->count() > 0;
    }

    /**
     * Get human-readable profile completion status
     */
    public function getProfileCompletionStatus(): string
    {
        $percentage = $this->profile_completion_percentage;

        return match (true) {
            $percentage === 100 => 'Complete',
            $percentage >= 75 => 'Almost Complete',
            $percentage >= 50 => 'Half Complete',
            $percentage >= 25 => 'Just Started',
            default => 'Not Started',
        };
    }

    /**
     * Get next recommended step for profile completion
     */
    public function getNextProfileStep(): ?string
    {
        $completion = $this->profile_completion ?? [];

        if (!$completion['basic_info'] ?? false) return 'basic_info';
        if (!$completion['documents'] ?? false) return 'documents';
        if (!$completion['bank_details'] ?? false) return 'bank_details';
        if (!$completion['services'] ?? false) return 'services';
        if (!$completion['schedule'] ?? false) return 'schedule';

        return null;
    }
}
