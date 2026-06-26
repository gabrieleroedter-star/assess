<?php

declare(strict_types=1);

namespace App\DTO\Assessment;

final readonly class AdPersonamSollProfileData
{
    /**
     * @param  array<string, int>  $questionnaireScores
     * @param  array<string, int>  $derivedProfile
     */
    public function __construct(
        public array $questionnaireScores,
        public array $derivedProfile,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'questionnaire_scores' => $this->questionnaireScores,
            'derived_profile' => $this->derivedProfile,
        ];
    }
}
