<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\BackgroundCheckExport;
use App\Models\CaseFile;
use App\Models\ReportExport;
use App\Support\InternalApiPrincipal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class InternalApiPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_can_read_cases_and_exports_but_cannot_write(): void
    {
        $caseFile = CaseFile::factory()->create();
        $reportExport = ReportExport::factory()->for($caseFile)->create();
        $backgroundExport = BackgroundCheckExport::factory()->for($caseFile)->create();
        $viewerGate = Gate::forUser(new InternalApiPrincipal('viewer'));

        $this->assertTrue($viewerGate->allows('viewAny', CaseFile::class));
        $this->assertTrue($viewerGate->allows('view', $caseFile));
        $this->assertTrue($viewerGate->allows('view', $reportExport));
        $this->assertTrue($viewerGate->allows('view', $backgroundExport));
        $this->assertFalse($viewerGate->allows('create', CaseFile::class));
        $this->assertFalse($viewerGate->allows('update', $caseFile));
        $this->assertFalse($viewerGate->allows('exportAssessment', $caseFile));
        $this->assertFalse($viewerGate->allows('manageResearch', $caseFile));
    }

    public function test_operator_can_create_update_generate_and_export(): void
    {
        $caseFile = CaseFile::factory()->create();
        $operatorGate = Gate::forUser(new InternalApiPrincipal('operator'));

        $this->assertTrue($operatorGate->allows('create', CaseFile::class));
        $this->assertTrue($operatorGate->allows('update', $caseFile));
        $this->assertTrue($operatorGate->allows('generateAssessment', $caseFile));
        $this->assertTrue($operatorGate->allows('exportAssessment', $caseFile));
        $this->assertTrue($operatorGate->allows('manageResearch', $caseFile));
        $this->assertTrue($operatorGate->allows('exportBackgroundCheck', $caseFile));
    }
}
