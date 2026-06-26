<?php

declare(strict_types=1);

namespace App\DTO\Research;

class SearchRequest
{
    /**
     * @param  array<int, string>  $sourceCategories
     */
    public function __construct(
        public readonly string $subjectKey,
        public readonly string $role,
        public readonly string $organization,
        public readonly string $researchObjective,
        public readonly array $sourceCategories = ['company', 'register', 'news', 'social', 'publication', 'legal'],
    ) {}
}
