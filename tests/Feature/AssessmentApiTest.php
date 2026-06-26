<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssessmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_case_and_stores_anonymized_assessment_text(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 001 - anonymisierte Potentialanalyse',
            'subject_key' => 'P001 / XY',
            'role' => 'Head International Sales',
            'organization' => 'ORG001 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
        ])
            ->assertCreated()
            ->assertJsonPath('data.subject_key', 'P001 / XY')
            ->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'hogan',
            'text' => 'Hogan HBRI 92. Perzentil. BIP Handlungsorientierung. adPersonam Soll-Profil zur Zielrolle.',
        ])
            ->assertCreated()
            ->assertJsonPath('data.kind', 'hogan')
            ->assertJsonPath('data.detected_instruments.0', 'hogan')
            ->assertJsonPath('data.detected_instruments.1', 'bip');
    }

    public function test_it_generates_a_draft_with_missing_input_warnings(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 002 - anonymisierte Potentialanalyse',
            'subject_key' => 'P002 / XY',
            'role' => 'CFO',
            'organization' => 'ORG002 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'hogan',
            'text' => 'Hogan HBRI 92. Perzentil.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment/generate")
            ->assertCreated()
            ->assertJsonPath('data.readiness', 'incomplete')
            ->assertJsonPath('data.final_export_allowed', false)
            ->assertJsonPath('data.detected_instruments.0', 'hogan')
            ->assertJsonPath('data.missing_inputs.0', 'bip')
            ->assertJsonPath('data.readiness_checklist.0.id', 'role_profile')
            ->assertJsonPath('data.readiness_checklist.0.status', 'missing')
            ->assertJsonPath('data.readiness_checklist.2.id', 'hogan')
            ->assertJsonPath('data.readiness_checklist.2.status', 'fulfilled')
            ->assertJsonPath('data.readiness_checklist.4.id', 'linc')
            ->assertJsonPath('data.readiness_checklist.4.status', 'optional');
    }

    public function test_it_stores_private_anonymization_key_entries_separately_from_reports(): void
    {
        Storage::fake('local');

        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 008 - anonymisierte Potentialanalyse',
            'subject_key' => 'P008 / XY',
            'role' => 'CFO',
            'organization' => 'ORG008 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/anonymization-key", [
            'entries' => [
                [
                    'type' => 'person',
                    'original' => 'Dr. Maria Muster',
                    'replacement' => 'P008',
                    'note' => 'Assessierte Person',
                ],
                [
                    'type' => 'organization',
                    'original' => 'Beispiel AG',
                    'replacement' => 'ORG008',
                    'note' => 'Zielunternehmen',
                ],
            ],
        ])
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.replacement', 'ORG008')
            ->assertJsonMissing(['original' => 'Dr. Maria Muster']);

        $rawOriginal = DB::table('anonymization_key_entries')
            ->where('case_file_id', $caseId)
            ->where('replacement_value', 'P008')
            ->value('original_value');

        $this->assertIsString($rawOriginal);
        $this->assertNotSame('Dr. Maria Muster', $rawOriginal);

        $export = $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'Export ohne privaten Anonymisierungsschluessel geprueft.',
            'anonymized_confirmed' => true,
            'interpretation_reviewed' => true,
            'format' => 'html',
        ])
            ->assertCreated()
            ->json('data');

        $this->assertStringNotContainsString('Dr. Maria Muster', json_encode($export, JSON_THROW_ON_ERROR));
        $this->assertStringNotContainsString('Beispiel AG', json_encode($export, JSON_THROW_ON_ERROR));
    }

    public function test_it_normalizes_profiles_before_generating_a_ready_draft(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 003 - anonymisierte Potentialanalyse',
            'subject_key' => 'P003 / XY',
            'role' => 'Head International Sales',
            'organization' => 'ORG003 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'role_profile',
            'text' => 'Rollenprofil / Zielrolle: internationale Steuerung, Stakeholder-Mobilisierung und Umsetzung.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'adpersonam',
            'text' => 'adPersonam Soll-Profil: Belastbarkeit 73. adPersonam Ist-Profil: Belastbarkeit 83.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'hogan',
            'text' => 'Hogan HBRI 92. Perzentil.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'bip',
            'text' => 'BIP Handlungsorientierung und Gewissenhaftigkeit.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment/generate")
            ->assertCreated()
            ->assertJsonPath('data.readiness', 'ready_for_review')
            ->assertJsonPath('data.final_export_allowed', true)
            ->assertJsonPath('data.sections.0.content.headline', 'Fuehrungspotenzial vorhanden - mit gezielt zu pruefenden Entwicklungsfeldern')
            ->assertJsonPath('data.sections.0.content.key_metrics.1.label', 'HBRI')
            ->assertJsonPath('data.sections.1.content.readiness_checklist.0.status', 'fulfilled')
            ->assertJsonPath('data.sections.1.content.normalized_profiles.0.instrument', 'role_profile')
            ->assertJsonPath('data.sections.2.content.recommendation', 'Ja, aber')
            ->assertJsonPath('data.sections.2.content.competencies.0.competence', 'Analytik & Strategie')
            ->assertJsonPath('data.sections.2.content.feedback_guides.client', 'Empfehlung: Ja, aber. Die Auftraggeberin sollte die Red Flags priorisiert validieren und die Empfehlung erst nach Klaerung der offenen Fragen finalisieren. Zentrale Klaerungsfrage: Welche konkreten Situationen belegen oder entkraeften die markierten Red Flags?');

        $this->getJson("/api/v1/cases/{$caseId}/assessment/profiles")
            ->assertOk()
            ->assertJsonCount(4, 'data');
    }

    public function test_it_exports_an_approved_assessment_report_as_private_html(): void
    {
        Storage::fake('local');

        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 004 - anonymisierte Potentialanalyse',
            'subject_key' => 'P004 / XY',
            'role' => 'Head International Sales',
            'organization' => 'ORG004 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'role_profile',
            'text' => 'Rollenprofil / Zielrolle: internationale Steuerung, Stakeholder-Mobilisierung und Umsetzung.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'adpersonam',
            'text' => 'adPersonam Soll-Profil: Belastbarkeit 73. adPersonam Ist-Profil: Belastbarkeit 83.',
        ])->assertCreated();

        $export = $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'Anonymisierte Datenbasis und Interpretation fachlich geprueft.',
            'anonymized_confirmed' => true,
            'interpretation_reviewed' => true,
            'format' => 'html',
        ])
            ->assertCreated()
            ->assertJsonPath('data.format', 'html')
            ->assertJsonPath('data.branding', 'slup')
            ->assertJsonPath('data.metadata.approval.reviewed_by', 'Dr. Roedter')
            ->assertJsonPath('data.metadata.approval.anonymized_confirmed', true)
            ->assertJsonPath('data.metadata.approval.interpretation_reviewed', true)
            ->json('data');

        $this->assertStringStartsWith('/api/v1/cases/'.$caseId.'/assessment/exports/', $export['download_url']);
        $files = Storage::disk('local')->allFiles('report-exports/'.$caseId);
        $this->assertCount(1, $files);
        $html = Storage::disk('local')->get($files[0]);
        $this->assertStringContainsString('Datenbasis, Readiness und Instrumente', $html);
        $this->assertStringContainsString('Soll-/Rollenprofil', $html);
        $this->assertStringContainsString('adPersonam Ist-/Soll-Profil', $html);
        $this->assertStringContainsString('Hogan Reports', $html);
        $this->assertStringContainsString('BIP Profil', $html);
        $this->assertStringContainsString('LINC Profiler', $html);
        $this->assertStringContainsString('optional vorbereitet', $html);
        $this->assertStringContainsString('Stärken und Entwicklungsfelder', $html);
        $this->assertStringContainsString('Priorisierte Stärken', $html);
        $this->assertStringContainsString('Entwicklungsfelder', $html);
        $this->assertStringContainsString('Entscheidungslinie', $html);

        $this->get($export['download_url'])
            ->assertOk()
            ->assertHeader('content-type', 'text/html; charset=UTF-8');
    }

    public function test_it_exports_approved_assessment_report_as_pdf_and_docx(): void
    {
        Storage::fake('local');

        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 006 - anonymisierte Potentialanalyse',
            'subject_key' => 'P006 / XY',
            'role' => 'Head International Sales',
            'organization' => 'ORG006 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'hogan',
            'text' => 'Hogan HBRI 92. Perzentil.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'bip',
            'text' => 'BIP Handlungsorientierung und Gewissenhaftigkeit.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'adpersonam',
            'text' => 'adPersonam Soll-Profil: Belastbarkeit 73. adPersonam Ist-Profil: Belastbarkeit 83.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'role_profile',
            'text' => 'Rollenprofil / Zielrolle: internationale Steuerung, Stakeholder-Mobilisierung und Umsetzung.',
        ])->assertCreated();

        $pdf = $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'PDF-Export fachlich freigegeben.',
            'anonymized_confirmed' => true,
            'interpretation_reviewed' => true,
            'format' => 'pdf',
        ])
            ->assertCreated()
            ->assertJsonPath('data.format', 'pdf')
            ->assertJsonPath('data.metadata.renderer', 'assessment-pdf-v1')
            ->assertJsonPath('data.metadata.final_export_allowed', true)
            ->assertJsonPath('data.metadata.readiness_checklist.0.status', 'fulfilled')
            ->json('data');

        $this->get($pdf['download_url'])
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $pdfPath = collect(Storage::disk('local')->allFiles('report-exports/'.$caseId))
            ->first(fn (string $path) => str_ends_with($path, '.pdf'));
        $this->assertIsString($pdfPath);
        $pdfContents = Storage::disk('local')->get($pdfPath);
        $this->assertMatchesRegularExpression('/\\/Type\\s*\\/Pages[\\s\\S]*?\\/Count\\s+[1-9]/', $pdfContents);
        $this->assertStringContainsString('/MediaBox [0.000 0.000 595.280 841.890]', $pdfContents);

        $docx = $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'DOCX-Export fachlich freigegeben.',
            'anonymized_confirmed' => true,
            'interpretation_reviewed' => true,
            'format' => 'docx',
        ])
            ->assertCreated()
            ->assertJsonPath('data.format', 'docx')
            ->assertJsonPath('data.metadata.renderer', 'assessment-docx-v1')
            ->json('data');

        $this->assertStringEndsWith('.docx', $docx['file_name']);
        $this->get($docx['download_url'])
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $docxPath = collect(Storage::disk('local')->allFiles('report-exports/'.$caseId))
            ->first(fn (string $path) => str_ends_with($path, '.docx'));
        $this->assertIsString($docxPath);
        $absoluteDocxPath = Storage::disk('local')->path($docxPath);
        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($absoluteDocxPath));
        $documentXml = $zip->getFromName('word/document.xml');
        $zip->close();
        $this->assertIsString($documentXml);
        $this->assertStringContainsString('Executive and Talent Assessment Intelligence', $documentXml);
        $this->assertStringContainsString('LINC Profiler', $documentXml);
        $this->assertStringContainsString('optional vorbereitet', $documentXml);
    }

    public function test_it_blocks_final_pdf_or_docx_export_when_draft_is_incomplete(): void
    {
        Storage::fake('local');

        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 009 - unvollstaendige Datenbasis',
            'subject_key' => 'P009 / XY',
            'role' => 'CEO',
            'organization' => 'ORG009 / Zielunternehmen',
            'branding' => 'slup',
            'report_type' => 'selection',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment-inputs", [
            'kind' => 'hogan',
            'text' => 'Hogan HBRI 92. Perzentil.',
        ])->assertCreated();

        $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'PDF-Export trotz unvollstaendiger Datenbasis pruefen.',
            'anonymized_confirmed' => true,
            'interpretation_reviewed' => true,
            'format' => 'pdf',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['format']);

        $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'reviewed_by' => 'Dr. Roedter',
            'review_note' => 'HTML-Reviewfassung darf bei unvollstaendiger Datenbasis erstellt werden.',
            'anonymized_confirmed' => true,
            'interpretation_reviewed' => true,
            'format' => 'html',
        ])->assertCreated();
    }

    public function test_it_blocks_export_without_final_approval(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 005 - anonymisierte Potentialanalyse',
            'subject_key' => 'P005 / XY',
            'role' => 'CFO',
            'organization' => 'ORG005 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'format' => 'html',
        ])->assertUnprocessable();
    }

    public function test_it_blocks_export_without_review_documentation(): void
    {
        $caseId = $this->postJson('/api/v1/cases', [
            'title' => 'Case 007 - anonymisierte Potentialanalyse',
            'subject_key' => 'P007 / XY',
            'role' => 'COO',
            'organization' => 'ORG007 / Zielunternehmen',
        ])->json('data.id');

        $this->postJson("/api/v1/cases/{$caseId}/assessment/exports", [
            'final_approved' => true,
            'format' => 'html',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'reviewed_by',
                'review_note',
                'anonymized_confirmed',
                'interpretation_reviewed',
            ]);
    }
}
