<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AssessmentInput;
use App\Models\AssessmentProfile;
use App\Models\CaseFile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentProfile>
 */
class AssessmentProfileFactory extends Factory
{
    protected $model = AssessmentProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'assessment_input_id' => AssessmentInput::factory(),
            'instrument' => 'hogan',
            'normalized_data' => [
                'cognitive' => [
                    'hbri_percentile' => 92,
                ],
            ],
            'confidence' => 0.75,
            'notes' => ['factory'],
        ];
    }
}
