<?php

namespace App\Http\Resources;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin JobApplication
 */
class JobApplicationResource extends JsonResource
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
            'role_title' => $this->role_title,
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'applied_on' => $this->applied_on?->toDateString(),
            'notes' => $this->notes,
            'company_id' => $this->company_id,
            'company' => CompanyResource::make($this->whenLoaded('company')),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')),
            'status_history' => ApplicationStatusChangeResource::collection($this->whenLoaded('statusChanges')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
