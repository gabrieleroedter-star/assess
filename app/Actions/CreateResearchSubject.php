<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CaseFile;
use App\Models\ResearchSubject;

class CreateResearchSubject
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __invoke(CaseFile $caseFile, array $data): ResearchSubject
    {
        return ResearchSubject::query()->updateOrCreate(
            ['case_file_id' => $caseFile->id],
            [
                'subject_key' => $data['subject_key'],
                'role' => $data['role'] ?? $caseFile->role,
                'organization' => $data['organization'] ?? $caseFile->organization,
                'research_objective' => $data['research_objective'],
                'jurisdiction' => $data['jurisdiction'] ?? 'CH/EU',
                'metadata' => $data['metadata'] ?? [],
            ],
        );
    }
}
