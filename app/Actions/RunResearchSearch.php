<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTO\Research\SearchRequest;
use App\DTO\Research\SearchResult;
use App\Models\CaseFile;
use App\Research\ResearchProvider;

class RunResearchSearch
{
    public function __construct(
        private readonly ResearchProvider $researchProvider,
    ) {}

    /**
     * @return list<SearchResult>
     */
    public function __invoke(CaseFile $caseFile): array
    {
        $subject = $caseFile->researchSubject()->firstOrFail();

        return $this->researchProvider->search(new SearchRequest(
            subjectKey: $subject->subject_key,
            role: $subject->role ?? $caseFile->role,
            organization: $subject->organization ?? $caseFile->organization,
            researchObjective: $subject->research_objective,
        ));
    }
}
