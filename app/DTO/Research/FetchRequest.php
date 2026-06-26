<?php

declare(strict_types=1);

namespace App\DTO\Research;

class FetchRequest
{
    public function __construct(
        public readonly string $url,
        public readonly string $sourceCategory = 'other',
    ) {}
}
