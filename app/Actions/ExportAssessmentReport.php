<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use App\Models\ReportExport;
use App\Services\AssessmentReadinessChecklist;
use App\Services\AssessmentReportDocxRenderer;
use App\Services\AssessmentReportHtmlRenderer;
use App\Services\AssessmentReportPdfRenderer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ExportAssessmentReport
{
    public function __construct(
        private readonly GenerateLeadershipAssessmentDraft $generateDraft,
        private readonly AssessmentReportHtmlRenderer $htmlRenderer,
        private readonly AssessmentReportPdfRenderer $pdfRenderer,
        private readonly AssessmentReportDocxRenderer $docxRenderer,
        private readonly AssessmentReadinessChecklist $readinessChecklist,
    ) {}

    /**
     * @param  array<string, mixed>  $approval
     */
    public function __invoke(CaseFile $caseFile, array $approval): ReportExport
    {
        $format = (string) ($approval['format'] ?? 'html');
        $caseFile->load('reportDraft');
        $draft = $caseFile->reportDraft()->first() ?? ($this->generateDraft)($caseFile);
        $this->ensureFinalExportIsReady($draft, $format);
        $html = $this->htmlRenderer->render($caseFile, $draft);
        [$contents, $fileName, $renderer] = $this->renderContents($caseFile, $draft, $html, $format);
        $path = 'report-exports/'.$caseFile->id.'/'.now()->format('Ymd-His').'-'.$fileName;

        Storage::disk('local')->put($path, $contents);

        return $caseFile->reportExports()->create([
            'report_draft_id' => $draft->id,
            'format' => $format,
            'status' => 'created',
            'branding' => (string) $caseFile->branding,
            'report_type' => $caseFile->report_type->value,
            'file_path' => $path,
            'file_name' => $fileName,
            'checksum' => hash('sha256', $contents),
            'metadata' => [
                'renderer' => $renderer,
                'readiness' => $draft->readiness,
                'detected_instruments' => $draft->detected_instruments,
                'missing_inputs' => $draft->missing_inputs,
                'readiness_checklist' => $this->readinessChecklist->build(
                    $draft->detected_instruments ?? [],
                    $draft->missing_inputs ?? [],
                ),
                'final_export_allowed' => $draft->readiness === 'ready_for_review',
                'approval' => [
                    'final_approved' => true,
                    'reviewed_by' => $approval['reviewed_by'],
                    'review_note' => $approval['review_note'],
                    'anonymized_confirmed' => true,
                    'interpretation_reviewed' => true,
                    'approved_at' => now()->toISOString(),
                ],
            ],
            'exported_at' => now(),
        ]);
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private function renderContents(CaseFile $caseFile, ReportDraft $draft, string $html, string $format): array
    {
        return match ($format) {
            'pdf' => [$this->pdfRenderer->render($caseFile, $draft), str_replace('.html', '.pdf', $this->htmlRenderer->fileName($caseFile)), 'assessment-pdf-v1'],
            'docx' => [$this->docxRenderer->render($caseFile, $draft), $this->docxRenderer->fileName($caseFile), 'assessment-docx-v1'],
            default => [$html, $this->htmlRenderer->fileName($caseFile), 'assessment-html-v1'],
        };
    }

    private function ensureFinalExportIsReady(ReportDraft $draft, string $format): void
    {
        if ($format === 'html' || $draft->readiness === 'ready_for_review') {
            return;
        }

        throw ValidationException::withMessages([
            'format' => 'PDF- und DOCX-Exporte sind gesperrt, bis die Datenbasis vollstaendig und der Draft ready_for_review ist. HTML bleibt als Reviewfassung erlaubt.',
        ]);
    }
}
