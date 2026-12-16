<?php

namespace App\Http\Resources;

use App\Models\ApplicationStatusChange;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ApplicationStatusChange
 */
class ApplicationStatusChangeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // The same {value, label} shape as the application's own status. null on the first row.
            'from' => $this->from_status === null ? null : [
                'value' => $this->from_status->value,
                'label' => $this->from_status->label(),
            ],
            'to' => [
                'value' => $this->to_status->value,
                'label' => $this->to_status->label(),
            ],
            'note' => $this->note,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
