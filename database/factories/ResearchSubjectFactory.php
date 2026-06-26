<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseFile;
use App\Models\ResearchSubject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResearchSubject>
 */
class ResearchSubjectFactory extends Factory
{
    protected $model = ResearchSubject::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'subject_key' => 'P'.$this->faker->numberBetween(100, 999),
            'role' => 'CEO',
            'organization' => 'ORG001 / Zielunternehmen',
            'research_objective' => 'Background-Check fuer ein C-Level-Gespraech.',
            'jurisdiction' => 'CH/EU',
            'metadata' => [],
        ];
    }
}
