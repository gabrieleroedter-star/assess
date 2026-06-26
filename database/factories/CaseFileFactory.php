<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseFile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CaseFile>
 */
class CaseFileFactory extends Factory
{
    protected $model = CaseFile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Case '.$this->faker->numberBetween(1, 999).' - anonymisierte Potentialanalyse',
            'subject_key' => 'P'.$this->faker->numberBetween(100, 999),
            'role' => 'Head International Sales',
            'organization' => 'ORG001 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
            'status' => 'draft',
        ];
    }
}
