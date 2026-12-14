<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;

class JobApplicationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): JobApplication
    {
        return $user->jobApplications()->create($this->fillAppliedOn($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(JobApplication $application, array $data): JobApplication
    {
        $application->update($this->fillAppliedOn($data, $application));

        return $application;
    }

    public function delete(JobApplication $application): void
    {
        $application->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function fillAppliedOn(array $data, ?JobApplication $application = null): array
    {
        $status = $data['status'] ?? $application?->status;
        $appliedOn = array_key_exists('applied_on', $data) ? $data['applied_on'] : $application?->applied_on;

        if ($status instanceof ApplicationStatus) {
            $status = $status->value;
        }

        if ($status !== null && $status !== ApplicationStatus::Wishlist->value && empty($appliedOn)) {
            $data['applied_on'] = now()->toDateString();
        }

        return $data;
    }
}
