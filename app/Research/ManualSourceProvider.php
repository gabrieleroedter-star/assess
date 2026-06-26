<?php

declare(strict_types=1);

namespace App\Research;

use App\Models\CaseFile;
use App\Models\ResearchSource;

class ManualSourceProvider
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function storeReviewedSource(CaseFile $caseFile, array $data): ResearchSource
    {
        $subject = $caseFile->researchSubject()->firstOrFail();

        $source = ResearchSource::query()->create([
            'case_file_id' => $caseFile->id,
            'research_subject_id' => $subject->id,
            'url' => $data['url'] ?? null,
            'title' => $data['title'],
            'publisher' => $data['publisher'] ?? null,
            'published_at' => $data['published_at'] ?? null,
            'retrieved_at' => now(),
            'source_category' => $data['source_category'] ?? 'manual',
            'credibility' => $data['credibility'] ?? 'medium',
            'excerpt' => $data['excerpt'] ?? null,
            'metadata' => [
                ...($data['metadata'] ?? []),
                'provider' => 'manual_source',
                'review_status' => 'human_reviewed',
            ],
        ]);

        foreach ($data['findings'] ?? [] as $finding) {
            $source->findings()->create([
                'case_file_id' => $caseFile->id,
                'finding_type' => $finding['finding_type'] ?? 'fact',
                'statement' => $finding['statement'],
                'fact_or_opinion' => $finding['fact_or_opinion'] ?? $this->factOrOpinion($finding['finding_type'] ?? 'fact'),
                'credibility' => $finding['credibility'] ?? $source->credibility,
                'confidence' => $finding['confidence'] ?? 'medium',
                'risk_level' => $finding['risk_level'] ?? 'medium',
                'requires_clarification' => $finding['requires_clarification'] ?? in_array($finding['finding_type'] ?? 'fact', ['gap', 'inconsistency', 'red_flag'], true),
                'metadata' => $finding['metadata'] ?? [],
            ]);
        }

        return $source->load('findings');
    }

    private function factOrOpinion(string $findingType): string
    {
        return match ($findingType) {
            'opinion' => 'opinion',
            'inconsistency', 'gap', 'red_flag', 'positive_signal' => 'inference',
            default => 'fact',
        };
    }
}
