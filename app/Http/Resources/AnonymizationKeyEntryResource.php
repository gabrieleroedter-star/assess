<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnonymizationKeyEntryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'case_file_id' => $this->case_file_id,
            'type' => $this->entity_type,
            'replacement' => $this->replacement_value,
            'note' => $this->note,
            'original_preview' => $this->previewOriginal((string) $this->original_value),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }

    private function previewOriginal(string $value): string
    {
        $length = mb_strlen($value);

        if ($length <= 2) {
            return str_repeat('*', $length);
        }

        return mb_substr($value, 0, 1).str_repeat('*', max(1, $length - 2)).mb_substr($value, -1);
    }
}
