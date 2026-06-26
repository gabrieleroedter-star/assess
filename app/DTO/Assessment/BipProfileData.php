<?php

declare(strict_types=1);

namespace App\DTO\Assessment;

final readonly class BipProfileData
{
    /**
     * @param  array<string, float>  $scores
     * @param  list<string>  $workStyleSignals
     * @param  array<string, float>  $highScores
     * @param  array<string, float>  $lowScores
     * @param  list<string>  $interpretationSignals
     */
    public function __construct(
        public array $scores,
        public array $workStyleSignals,
        public array $highScores,
        public array $lowScores,
        public array $interpretationSignals,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'scores' => $this->scores,
            'work_style_signals' => $this->workStyleSignals,
            'high_scores' => $this->highScores,
            'low_scores' => $this->lowScores,
            'interpretation_signals' => $this->interpretationSignals,
            'summary_hint' => $this->workStyleSignals ? implode(', ', array_slice($this->workStyleSignals, 0, 6)) : null,
        ];
    }
}
