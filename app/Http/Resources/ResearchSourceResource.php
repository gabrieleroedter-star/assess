<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResearchSourceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'case_file_id' => $this->case_file_id,
            'research_subject_id' => $this->research_subject_id,
            'url' => $this->url,
            'title' => $this->title,
            'publisher' => $this->publisher,
            'published_at' => $this->published_at?->toDateString(),
            'retrieved_at' => $this->retrieved_at?->toISOString(),
            'source_category' => $this->source_category,
            'credibility' => $this->credibility,
            'excerpt' => $this->excerpt,
            'findings' => ResearchFindingResource::collection($this->whenLoaded('findings')),
            'metadata' => $this->metadata,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
