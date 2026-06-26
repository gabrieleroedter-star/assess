<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BackgroundCheckExport;
use App\Models\CaseFile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BackgroundCheckExport>
 */
class BackgroundCheckExportFactory extends Factory
{
    protected $model = BackgroundCheckExport::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'format' => 'pdf',
            'status' => 'created',
            'file_path' => 'background-check-exports/sample.pdf',
            'file_name' => 'background-check.pdf',
            'checksum' => hash('sha256', 'background-check'),
            'metadata' => [],
            'exported_at' => now(),
        ];
    }
}
