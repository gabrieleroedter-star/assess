<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResearchFindingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'case_file_id' => $this->case_file_id,
            'research_source_id' => $this->research_source_id,
            'finding_type' => $this->finding_type,
            'statement' => $this->statement,
            'fact_or_opinion' => $this->fact_or_opinion,
            'credibility' => $this->credibility,
            'confidence' => $this->confidence,
            'risk_level' => $this->risk_level,
            'requires_clarification' => $this->requires_clarification,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
