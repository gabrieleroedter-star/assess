<?php

declare(strict_types=1);

namespace App\Research;

use App\DTO\Research\FetchedSource;
use App\DTO\Research\FetchRequest;
use App\DTO\Research\SearchRequest;
use App\DTO\Research\SearchResult;

interface ResearchProvider
{
    /**
     * @return list<SearchResult>
     */
    public function search(SearchRequest $request): array;

    public function fetch(FetchRequest $request): FetchedSource;
}
