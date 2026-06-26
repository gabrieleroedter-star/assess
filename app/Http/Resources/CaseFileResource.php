<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CaseFileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subject_key' => $this->subject_key,
            'role' => $this->role,
            'organization' => $this->organization,
            'branding' => $this->branding,
            'report_type' => $this->report_type?->value,
            'status' => $this->status,
            'assessment_inputs_count' => $this->whenCounted('assessmentInputs'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
