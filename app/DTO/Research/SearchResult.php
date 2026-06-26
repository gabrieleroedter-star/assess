<?php

declare(strict_types=1);

namespace App\DTO\Research;

class SearchResult
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly string $url,
        public readonly string $title,
        public readonly string $sourceCategory,
        public readonly string $credibility = 'medium',
        public readonly ?string $publishedAt = null,
        public readonly array $metadata = [],
    ) {}
}
