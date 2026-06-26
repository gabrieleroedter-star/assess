<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\RunResearchSearch;
use App\DTO\Research\FetchedSource;
use App\DTO\Research\FetchRequest;
use App\DTO\Research\SearchRequest;
use App\DTO\Research\SearchResult;
use App\Models\CaseFile;
use App\Models\ResearchSubject;
use App\Research\ResearchProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RunResearchSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_builds_a_provider_search_request_from_the_research_subject(): void
    {
        $caseFile = CaseFile::factory()->create([
            'role' => 'CEO',
            'organization' => 'ORG001',
        ]);
        ResearchSubject::factory()->for($caseFile)->create([
            'subject_key' => 'P001',
            'role' => 'CFO',
            'organization' => 'ORG002',
            'research_objective' => 'Prepare CEO discussion.',
        ]);

        $provider = new class implements ResearchProvider
        {
            public ?SearchRequest $request = null;

            public function search(SearchRequest $request): array
            {
                $this->request = $request;

                return [
                    new SearchResult(
                        url: 'https://example.com/source',
                        title: 'Example source',
                        sourceCategory: 'news',
                    ),
                ];
            }

            public function fetch(FetchRequest $request): FetchedSource
            {
                return new FetchedSource(
                    url: $request->url,
                    title: 'Fetched source',
                    publisher: null,
                    publishedAt: null,
                    excerpt: '',
                );
            }
        };

        $results = (new RunResearchSearch($provider))($caseFile);

        $this->assertSame('P001', $provider->request?->subjectKey);
        $this->assertSame('CFO', $provider->request?->role);
        $this->assertSame('ORG002', $provider->request?->organization);
        $this->assertSame('Prepare CEO discussion.', $provider->request?->researchObjective);
        $this->assertCount(1, $results);
    }
}
