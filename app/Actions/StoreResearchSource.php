<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CaseFile;
use App\Models\ResearchSource;
use App\Research\ManualSourceProvider;

class StoreResearchSource
{
    public function __construct(
        private readonly ManualSourceProvider $manualSourceProvider,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function __invoke(CaseFile $caseFile, array $data): ResearchSource
    {
        return $this->manualSourceProvider->storeReviewedSource($caseFile, $data);
    }
}
