<?php

declare(strict_types=1);

namespace App\DTO\Assessment;

final readonly class RoleRequirementData
{
    /**
     * @param  list<string>  $requirementSignals
     */
    public function __construct(
        public array $requirementSignals,
        public int $textLength,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'requirement_signals' => $this->requirementSignals,
            'text_length' => $this->textLength,
        ];
    }
}
