<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use App\Models\ReportExport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportExport>
 */
class ReportExportFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'report_draft_id' => ReportDraft::factory(),
            'format' => 'html',
            'status' => 'created',
            'branding' => 'slup',
            'report_type' => 'selection',
            'file_path' => 'report-exports/1/report.html',
            'file_name' => 'report.html',
            'checksum' => hash('sha256', 'report'),
            'metadata' => ['renderer' => 'assessment-html-v1'],
            'exported_at' => now(),
        ];
    }
}
