<?php

declare(strict_types=1);

namespace App\DTO\Assessment;

final readonly class LeadershipCompetencyRequirementData
{
    /**
     * @param  list<string>  $roleSignals
     * @param  list<string>  $competencies
     */
    public function __construct(
        public array $roleSignals,
        public array $competencies,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'role_signals' => $this->roleSignals,
            'competencies' => $this->competencies,
        ];
    }
}
