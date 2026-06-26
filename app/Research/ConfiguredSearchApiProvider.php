<?php

declare(strict_types=1);

namespace App\Research;

use App\DTO\Research\FetchedSource;
use App\DTO\Research\FetchRequest;
use App\DTO\Research\SearchRequest;
use RuntimeException;

class ConfiguredSearchApiProvider implements ResearchProvider
{
    public function search(SearchRequest $request): array
    {
        throw new RuntimeException('No live research provider is configured for this prototype environment.');
    }

    public function fetch(FetchRequest $request): FetchedSource
    {
        throw new RuntimeException('No live research source fetcher is configured for this prototype environment.');
    }
}
