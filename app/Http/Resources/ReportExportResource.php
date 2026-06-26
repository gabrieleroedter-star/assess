<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportExportResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'case_file_id' => $this->case_file_id,
            'report_draft_id' => $this->report_draft_id,
            'format' => $this->format,
            'status' => $this->status,
            'branding' => $this->branding,
            'report_type' => $this->report_type,
            'file_name' => $this->file_name,
            'checksum' => $this->checksum,
            'metadata' => $this->metadata,
            'download_url' => "/api/v1/cases/{$this->case_file_id}/assessment/exports/{$this->id}/download",
            'exported_at' => $this->exported_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
