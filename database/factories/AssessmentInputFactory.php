<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AssessmentInput;
use App\Models\CaseFile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentInput>
 */
class AssessmentInputFactory extends Factory
{
    protected $model = AssessmentInput::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $text = 'Hogan HBRI 92. Perzentil und BIP Handlungsorientierung.';

        return [
            'case_file_id' => CaseFile::factory(),
            'kind' => 'hogan',
            'source_type' => 'pasted_text',
            'original_filename' => null,
            'stored_path' => null,
            'mime_type' => null,
            'size_bytes' => null,
            'text' => $text,
            'text_sha256' => hash('sha256', $text),
            'detected_instruments' => ['hogan', 'bip'],
            'metadata' => ['parser' => 'factory'],
        ];
    }
}
