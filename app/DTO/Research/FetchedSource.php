<?php

declare(strict_types=1);

namespace App\DTO\Research;

class FetchedSource
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly string $url,
        public readonly string $title,
        public readonly ?string $publisher,
        public readonly ?string $publishedAt,
        public readonly string $excerpt,
        public readonly string $credibility = 'medium',
        public readonly array $metadata = [],
    ) {}
}
