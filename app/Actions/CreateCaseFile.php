<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CaseFile;

class CreateCaseFile
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __invoke(array $data): CaseFile
    {
        return CaseFile::query()->create([
            'title' => $data['title'],
            'subject_key' => $data['subject_key'],
            'role' => $data['role'],
            'organization' => $data['organization'],
            'branding' => $data['branding'] ?? 'slup',
            'report_type' => $data['report_type'] ?? 'selection',
            'status' => 'draft',
        ]);
    }
}
