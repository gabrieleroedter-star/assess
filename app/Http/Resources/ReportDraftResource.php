<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\AssessmentReadinessChecklist;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportDraftResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'case_file_id' => $this->case_file_id,
            'status' => $this->status,
            'readiness' => $this->readiness,
            'detected_instruments' => $this->detected_instruments,
            'missing_inputs' => $this->missing_inputs,
            'readiness_checklist' => (new AssessmentReadinessChecklist)->build(
                $this->detected_instruments ?? [],
                $this->missing_inputs ?? [],
            ),
            'final_export_allowed' => $this->readiness === 'ready_for_review',
            'sections' => $this->sections,
            'assumptions' => $this->assumptions,
            'warnings' => $this->warnings,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
