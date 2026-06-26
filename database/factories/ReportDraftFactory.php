<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportDraft>
 */
class ReportDraftFactory extends Factory
{
    protected $model = ReportDraft::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'status' => 'draft',
            'readiness' => 'incomplete',
            'detected_instruments' => ['hogan'],
            'missing_inputs' => ['bip', 'adpersonam', 'role_profile'],
            'sections' => [],
            'assumptions' => [],
            'warnings' => [],
        ];
    }
}
