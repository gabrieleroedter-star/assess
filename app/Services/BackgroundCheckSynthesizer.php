<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CaseFile;
use Illuminate\Support\Collection;

class BackgroundCheckSynthesizer
{
    /**
     * @return array<string, mixed>
     */
    public function synthesize(CaseFile $caseFile): array
    {
        $subject = $caseFile->researchSubject;
        $sources = $caseFile->researchSources;
        $findings = $sources->flatMap(fn ($source) => $source->findings);

        return [
            'status' => $this->status($subject !== null, $sources, $findings),
            'subject' => [
                'subject_key' => $subject?->subject_key ?? $caseFile->subject_key,
                'role' => $subject?->role ?? $caseFile->role,
                'organization' => $subject?->organization ?? $caseFile->organization,
                'research_objective' => $subject?->research_objective,
                'jurisdiction' => $subject?->jurisdiction ?? 'CH/EU',
            ],
            'source_coverage' => $this->sourceCoverage($sources),
            'executive_summary' => $this->executiveSummary($sources, $findings),
            'findings' => $this->findings($sources),
            'inconsistencies' => $this->statementsByType($findings, 'inconsistency'),
            'gaps_requiring_clarification' => $this->clarificationGaps($findings, $sources),
            'red_flags' => $this->statementsByType($findings, 'red_flag'),
            'positive_signals' => $this->statementsByType($findings, 'positive_signal'),
            'risk_assessment' => $this->riskAssessment($sources, $findings),
            'research_prompt' => $this->researchPrompt(),
        ];
    }

    /**
     * @param  Collection<int, mixed>  $sources
     * @param  Collection<int, mixed>  $findings
     */
    private function status(bool $hasSubject, Collection $sources, Collection $findings): string
    {
        if (! $hasSubject || $sources->isEmpty()) {
            return 'incomplete';
        }

        if ($findings->where('requires_clarification', true)->isNotEmpty()) {
            return 'needs_review';
        }

        return 'ready_for_review';
    }

    /**
     * @param  Collection<int, mixed>  $sources
     * @return array<int, array<string, mixed>>
     */
    private function sourceCoverage(Collection $sources): array
    {
        $required = ['company', 'register', 'news', 'social', 'publication', 'legal'];
        $present = $sources->pluck('source_category')->filter()->unique()->values()->all();

        return array_map(fn (string $category): array => [
            'category' => $category,
            'status' => in_array($category, $present, true) ? 'covered' : 'missing',
        ], $required);
    }

    /**
     * @param  Collection<int, mixed>  $sources
     * @param  Collection<int, mixed>  $findings
     */
    private function executiveSummary(Collection $sources, Collection $findings): string
    {
        if ($sources->isEmpty()) {
            return 'Noch keine belastbare Background-Check-Synthese moeglich, da keine Quellen hinterlegt sind.';
        }

        $highRisk = $findings->where('risk_level', 'high')->count();
        $clarifications = $findings->where('requires_clarification', true)->count();
        $highCredibility = $sources->where('credibility', 'high')->count();

        return "Aus {$sources->count()} Quellen wurden {$findings->count()} Befunde verdichtet. {$highCredibility} Quellen sind als hoch glaubwuerdig eingestuft. {$highRisk} Befunde tragen ein hohes Risiko; {$clarifications} Punkte muessen vor einer finalen Entscheidung geklaert werden.";
    }

    /**
     * @param  Collection<int, mixed>  $sources
     * @return array<int, array<string, mixed>>
     */
    private function findings(Collection $sources): array
    {
        return $sources->flatMap(fn ($source) => $source->findings->map(fn ($finding): array => [
            'statement' => $finding->statement,
            'finding_type' => $finding->finding_type,
            'fact_or_opinion' => $finding->fact_or_opinion,
            'credibility' => $finding->credibility,
            'confidence' => $finding->confidence,
            'risk_level' => $finding->risk_level,
            'requires_clarification' => $finding->requires_clarification,
            'source' => [
                'title' => $source->title,
                'publisher' => $source->publisher,
                'url' => $source->url,
                'published_at' => $source->published_at?->toDateString(),
                'retrieved_at' => $source->retrieved_at?->toISOString(),
                'source_category' => $source->source_category,
                'credibility' => $source->credibility,
            ],
        ]))->values()->all();
    }

    /**
     * @param  Collection<int, mixed>  $findings
     * @return array<int, string>
     */
    private function statementsByType(Collection $findings, string $type): array
    {
        return $findings
            ->where('finding_type', $type)
            ->pluck('statement')
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, mixed>  $findings
     * @param  Collection<int, mixed>  $sources
     * @return array<int, string>
     */
    private function clarificationGaps(Collection $findings, Collection $sources): array
    {
        $gaps = $findings
            ->filter(fn ($finding) => $finding->requires_clarification || $finding->finding_type === 'gap')
            ->pluck('statement')
            ->values()
            ->all();

        foreach ($this->sourceCoverage($sources) as $coverage) {
            if ($coverage['status'] === 'missing') {
                $gaps[] = "Quellenkategorie noch nicht geprueft: {$coverage['category']}.";
            }
        }

        return array_values(array_unique($gaps));
    }

    /**
     * @param  Collection<int, mixed>  $sources
     * @param  Collection<int, mixed>  $findings
     * @return array<string, mixed>
     */
    private function riskAssessment(Collection $sources, Collection $findings): array
    {
        $highRiskCount = $findings->where('risk_level', 'high')->count();
        $lowCredibilityCount = $sources->where('credibility', 'low')->count();
        $clarificationCount = $findings->where('requires_clarification', true)->count();

        $level = match (true) {
            $highRiskCount >= 2 => 'high',
            $highRiskCount === 1 || $clarificationCount >= 3 || $lowCredibilityCount >= 2 => 'medium',
            $sources->isEmpty() => 'unknown',
            default => 'low',
        };

        return [
            'level' => $level,
            'confidence' => $sources->count() >= 4 ? 'medium' : 'low',
            'summary' => $this->riskSummary($level, $highRiskCount, $clarificationCount),
        ];
    }

    private function riskSummary(string $level, int $highRiskCount, int $clarificationCount): string
    {
        return match ($level) {
            'high' => "Erhoehtes Background-Risiko: {$highRiskCount} Befunde sind hoch priorisiert und muessen vor Entscheidung geklaert werden.",
            'medium' => "Moderates Background-Risiko: {$clarificationCount} offene Punkte brauchen gezielte Validierung im Gespraech oder ueber Zusatzquellen.",
            'low' => 'Aktuell kein erhoehtes Background-Risiko aus den hinterlegten Quellen erkennbar.',
            default => 'Risiko noch nicht beurteilbar, da die Quellenbasis fehlt.',
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function researchPrompt(): array
    {
        return [
            'instruction' => 'Conduct a comprehensive background check. Search systematically across public source categories, distinguish facts from opinions, identify inconsistencies and gaps, and synthesize an integrated executive risk assessment.',
            'required_per_finding' => ['source', 'publication_date', 'credibility', 'fact_or_opinion', 'inconsistencies', 'clarification_gaps', 'confidence'],
        ];
    }
}
