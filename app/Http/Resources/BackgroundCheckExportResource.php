<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BackgroundCheckExportResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'case_file_id' => $this->case_file_id,
            'format' => $this->format,
            'status' => $this->status,
            'file_name' => $this->file_name,
            'checksum' => $this->checksum,
            'metadata' => $this->metadata,
            'download_url' => "/api/v1/cases/{$this->case_file_id}/background-check/exports/{$this->id}/download",
            'exported_at' => $this->exported_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
