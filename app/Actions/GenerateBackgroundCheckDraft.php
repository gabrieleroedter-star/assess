<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CaseFile;
use App\Services\BackgroundCheckSynthesizer;

class GenerateBackgroundCheckDraft
{
    public function __construct(
        private readonly BackgroundCheckSynthesizer $synthesizer,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function __invoke(CaseFile $caseFile): array
    {
        return $this->synthesizer->synthesize(
            $caseFile->load([
                'researchSubject',
                'researchSources' => fn ($query) => $query->with('findings')->latest(),
            ]),
        );
    }
}
