<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\CaseFile;
use App\Models\ResearchSubject;
use App\Research\ManualSourceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManualSourceProviderTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_stores_reviewed_manual_sources_with_provider_metadata_and_classified_findings(): void
    {
        $caseFile = CaseFile::factory()->create();
        ResearchSubject::factory()->for($caseFile)->create();

        $source = (new ManualSourceProvider)->storeReviewedSource($caseFile, [
            'url' => 'https://example.com/profile',
            'title' => 'Executive profile',
            'source_category' => 'news',
            'credibility' => 'high',
            'findings' => [
                [
                    'finding_type' => 'gap',
                    'statement' => 'Board role timing requires clarification.',
                ],
            ],
        ]);

        $this->assertSame('manual_source', $source->metadata['provider']);
        $this->assertSame('human_reviewed', $source->metadata['review_status']);
        $this->assertCount(1, $source->findings);
        $this->assertSame('inference', $source->findings[0]->fact_or_opinion);
        $this->assertTrue($source->findings[0]->requires_clarification);
    }
}
