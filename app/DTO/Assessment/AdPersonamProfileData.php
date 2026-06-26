<?php

declare(strict_types=1);

namespace App\DTO\Assessment;

final readonly class AdPersonamProfileData
{
    /**
     * @param  list<array<string, mixed>>  $roleFitRows
     * @param  array<string, int>  $questionnaireScores
     * @param  array<string, int>  $derivedSollProfile
     * @param  list<string>  $interpretationSignals
     */
    public function __construct(
        public array $roleFitRows,
        public ?float $averageDelta,
        public array $questionnaireScores,
        public array $derivedSollProfile,
        public array $interpretationSignals,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'role_fit_rows' => $this->roleFitRows,
            'average_delta' => $this->averageDelta,
            'questionnaire_scores' => $this->questionnaireScores,
            'derived_soll_profile' => $this->derivedSollProfile,
            'interpretation_signals' => $this->interpretationSignals,
        ];
    }
}
