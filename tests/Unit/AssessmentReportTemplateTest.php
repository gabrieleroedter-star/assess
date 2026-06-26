<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\ReportType;
use App\Models\CaseFile;
use App\Services\AssessmentReportTemplate;
use PHPUnit\Framework\TestCase;

class AssessmentReportTemplateTest extends TestCase
{
    public function test_it_provides_consistent_branding_toc_and_footer_metadata(): void
    {
        $caseFile = new CaseFile([
            'subject_key' => 'P001 / XY',
            'role' => 'Head International Sales',
            'organization' => 'ORG001 / Zielunternehmen',
            'report_type' => ReportType::Selection,
        ]);

        $template = new AssessmentReportTemplate;
        $brand = $template->branding('slup');

        $this->assertSame('Schluchter, Licci & Partner', $brand['name']);
        $this->assertSame('SLP', $brand['short_name']);
        $this->assertSame('Executive and Talent Assessment Intelligence', $template->reportTitle($caseFile));
        $this->assertSame('Datenbasis, Readiness und Instrumente', $template->tableOfContents()[1]['title']);
        $this->assertSame('Selektion', $template->footerMeta($caseFile, $brand)['analysis_type']);
        $this->assertStringContainsString('ORG001 / Zielunternehmen', $template->footerLine($caseFile, $brand));

        $instrumentStatus = $template->instrumentStatus([
            'readiness_checklist' => [
                ['id' => 'role_profile', 'status' => 'fulfilled', 'detail' => 'Vorhanden.'],
                ['id' => 'adpersonam', 'status' => 'fulfilled', 'detail' => 'Vorhanden.'],
                ['id' => 'hogan', 'status' => 'fulfilled', 'detail' => 'Vorhanden.'],
                ['id' => 'bip', 'status' => 'fulfilled', 'detail' => 'Vorhanden.'],
                ['id' => 'linc', 'status' => 'optional', 'detail' => 'Optional vorbereitet.'],
            ],
        ]);

        $this->assertSame('LINC Profiler', $instrumentStatus[4]['label']);
        $this->assertSame('optional', $instrumentStatus[4]['status']);
    }
}
