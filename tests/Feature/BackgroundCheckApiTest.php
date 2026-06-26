<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackgroundCheckApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_research_subject_sources_and_background_check_draft(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 010 - Background Check',
            'subject_key' => 'P010 / XY',
            'role' => 'CEO',
            'organization' => 'ORG010 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/research-subject", [
            'subject_key' => 'P010 / XY',
            'role' => 'CEO',
            'organization' => 'ORG010 / Zielunternehmen',
            'research_objective' => 'Quellenbasierter Background-Check fuer ein CEO-Gespraech.',
            'jurisdiction' => 'CH/EU',
        ])
            ->assertCreated()
            ->assertJsonPath('data.subject_key', 'P010 / XY')
            ->assertJsonPath('data.jurisdiction', 'CH/EU');

        $this->postJson("/api/v1/cases/{$caseId}/research/sources", [
            'url' => 'https://example.com/profile',
            'title' => 'Interview zur Transformation',
            'publisher' => 'Business Medium',
            'published_at' => '2026-05-10',
            'source_category' => 'news',
            'credibility' => 'high',
            'excerpt' => 'Die Person beschreibt eine erfolgreiche Transformation und kontroverse Restrukturierung.',
            'findings' => [
                [
                    'finding_type' => 'positive_signal',
                    'statement' => 'Mehrere Aussagen stuetzen Transformationserfahrung in komplexem Umfeld.',
                    'fact_or_opinion' => 'inference',
                    'credibility' => 'high',
                    'confidence' => 'medium',
                    'risk_level' => 'low',
                    'requires_clarification' => false,
                ],
                [
                    'finding_type' => 'red_flag',
                    'statement' => 'Kontroverse Restrukturierung sollte mit Referenzen validiert werden.',
                    'fact_or_opinion' => 'inference',
                    'credibility' => 'high',
                    'confidence' => 'medium',
                    'risk_level' => 'high',
                    'requires_clarification' => true,
                ],
            ],
        ])
            ->assertCreated()
            ->assertJsonPath('data.source_category', 'news')
            ->assertJsonPath('data.findings.0.finding_type', 'positive_signal')
            ->assertJsonPath('data.findings.1.requires_clarification', true);

        $this->getJson("/api/v1/cases/{$caseId}/research/sources")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->postJson("/api/v1/cases/{$caseId}/background-check/generate")
            ->assertCreated()
            ->assertJsonPath('data.status', 'needs_review')
            ->assertJsonPath('data.source_coverage.2.category', 'news')
            ->assertJsonPath('data.source_coverage.2.status', 'covered')
            ->assertJsonPath('data.findings.1.source.published_at', '2026-05-10')
            ->assertJsonPath('data.red_flags.0', 'Kontroverse Restrukturierung sollte mit Referenzen validiert werden.')
            ->assertJsonPath('data.risk_assessment.level', 'medium')
            ->assertJsonPath('data.research_prompt.required_per_finding.0', 'source');
    }

    public function test_it_exports_reviewed_background_check_as_private_pdf(): void
    {
        Storage::fake('local');

        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 013 - Background Export',
            'subject_key' => 'P013 / XY',
            'role' => 'CEO',
            'organization' => 'ORG013 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/research-subject", [
            'subject_key' => 'P013 / XY',
            'role' => 'CEO',
            'organization' => 'ORG013 / Zielunternehmen',
            'research_objective' => 'Quellenbasierter Background-Check fuer ein CEO-Gespraech.',
            'jurisdiction' => 'CH/EU',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/research/sources", [
            'url' => 'https://example.com/background',
            'title' => 'Register- und Medienhinweis',
            'publisher' => 'Public Source',
            'published_at' => '2026-06-01',
            'source_category' => 'register',
            'credibility' => 'high',
            'findings' => [
                [
                    'finding_type' => 'fact',
                    'statement' => 'Keine negativen Registerhinweise in der geprüften Quelle.',
                    'fact_or_opinion' => 'fact',
                    'credibility' => 'high',
                    'confidence' => 'medium',
                    'risk_level' => 'low',
                ],
            ],
        ])->assertCreated();

        $export = $this->postJson("/api/v1/cases/{$caseId}/background-check/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'Quellen und Identitaetsabgleich geprueft.',
            'sources_reviewed' => true,
            'identity_match_reviewed' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('data.format', 'pdf')
            ->assertJsonPath('data.metadata.renderer', 'background-check-pdf-v1')
            ->assertJsonPath('data.metadata.approval.sources_reviewed', true)
            ->json('data');

        $this->assertStringStartsWith('/api/v1/cases/'.$caseId.'/background-check/exports/', $export['download_url']);
        $files = Storage::disk('local')->allFiles('background-check-exports/'.$caseId);
        $this->assertCount(1, $files);
        $pdf = Storage::disk('local')->get($files[0]);
        $this->assertMatchesRegularExpression('/\\/Type\\s*\\/Pages[\\s\\S]*?\\/Count\\s+[1-9]/', $pdf);

        $this->get($export['download_url'])
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_it_blocks_background_check_pdf_when_sources_are_missing(): void
    {
        Storage::fake('local');

        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 014 - Background Export Block',
            'subject_key' => 'P014 / XY',
            'role' => 'CEO',
            'organization' => 'ORG014 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/background-check/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'Soll blockieren.',
            'sources_reviewed' => true,
            'identity_match_reviewed' => true,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['background_check']);
    }

    public function test_it_requires_a_research_subject_before_storing_sources(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 011 - Background Check',
            'subject_key' => 'P011 / XY',
            'role' => 'CFO',
            'organization' => 'ORG011 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/research/sources", [
            'title' => 'Company register entry',
            'source_category' => 'register',
        ])->assertNotFound();
    }

    public function test_it_rejects_private_or_local_research_source_urls(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 012 - SSRF Schutz',
            'subject_key' => 'P012 / XY',
            'role' => 'CEO',
            'organization' => 'ORG012 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/research-subject", [
            'subject_key' => 'P012 / XY',
            'role' => 'CEO',
            'organization' => 'ORG012 / Zielunternehmen',
            'research_objective' => 'Background-Check mit Quellenvalidierung.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/research/sources", [
            'url' => 'http://127.0.0.1/admin',
            'title' => 'Interne Adresse',
            'source_category' => 'manual',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['url']);
    }

    public function test_research_search_endpoint_is_explicit_when_provider_is_not_configured(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 015 - Research Search',
            'subject_key' => 'P015 / XY',
            'role' => 'CEO',
            'organization' => 'ORG015 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/research-subject", [
            'subject_key' => 'P015 / XY',
            'role' => 'CEO',
            'organization' => 'ORG015 / Zielunternehmen',
            'research_objective' => 'Background-Check mit spaeterem Provider.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/research/search")
            ->assertStatus(501)
            ->assertJsonPath('status', 'provider_not_configured');
    }
}
