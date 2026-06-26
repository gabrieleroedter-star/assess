<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseFile;
use App\Models\ResearchSource;
use App\Models\ResearchSubject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResearchSource>
 */
class ResearchSourceFactory extends Factory
{
    protected $model = ResearchSource::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'research_subject_id' => ResearchSubject::factory(),
            'url' => $this->faker->url(),
            'title' => $this->faker->sentence(5),
            'publisher' => $this->faker->company(),
            'published_at' => $this->faker->date(),
            'retrieved_at' => now(),
            'source_category' => 'news',
            'credibility' => 'medium',
            'excerpt' => $this->faker->paragraph(),
            'metadata' => [],
        ];
    }
}
