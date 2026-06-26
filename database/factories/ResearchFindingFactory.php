<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseFile;
use App\Models\ResearchFinding;
use App\Models\ResearchSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResearchFinding>
 */
class ResearchFindingFactory extends Factory
{
    protected $model = ResearchFinding::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'research_source_id' => ResearchSource::factory(),
            'finding_type' => 'fact',
            'statement' => $this->faker->sentence(12),
            'fact_or_opinion' => 'fact',
            'credibility' => 'medium',
            'confidence' => 'medium',
            'risk_level' => 'medium',
            'requires_clarification' => false,
            'metadata' => [],
        ];
    }
}
