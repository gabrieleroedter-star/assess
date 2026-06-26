<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\BackgroundCheckExport;
use App\Models\CaseFile;
use App\Services\BackgroundCheckPdfRenderer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ExportBackgroundCheckReport
{
    public function __construct(
        private readonly GenerateBackgroundCheckDraft $generateDraft,
        private readonly BackgroundCheckPdfRenderer $renderer,
    ) {}

    /**
     * @param  array<string, mixed>  $approval
     */
    public function __invoke(CaseFile $caseFile, array $approval): BackgroundCheckExport
    {
        $draft = ($this->generateDraft)($caseFile);
        $this->ensureExportable($draft);
        $contents = $this->renderer->render($caseFile, $draft);
        $fileName = $this->renderer->fileName($caseFile);
        $path = 'background-check-exports/'.$caseFile->id.'/'.now()->format('Ymd-His').'-'.$fileName;

        Storage::disk('local')->put($path, $contents);

        return $caseFile->backgroundCheckExports()->create([
            'format' => 'pdf',
            'status' => 'created',
            'file_path' => $path,
            'file_name' => $fileName,
            'checksum' => hash('sha256', $contents),
            'metadata' => [
                'renderer' => 'background-check-pdf-v1',
                'draft_status' => $draft['status'] ?? 'unknown',
                'risk_assessment' => $draft['risk_assessment'] ?? [],
                'source_coverage' => $draft['source_coverage'] ?? [],
                'approval' => [
                    'final_approved' => true,
                    'reviewed_by' => $approval['reviewed_by'],
                    'review_note' => $approval['review_note'],
                    'sources_reviewed' => true,
                    'identity_match_reviewed' => true,
                    'approved_at' => now()->toISOString(),
                ],
            ],
            'exported_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $draft
     */
    private function ensureExportable(array $draft): void
    {
        if (($draft['status'] ?? null) !== 'incomplete') {
            return;
        }

        throw ValidationException::withMessages([
            'background_check' => 'Background-Check-PDF ist gesperrt, bis Research Subject und mindestens eine Quelle hinterlegt sind.',
        ]);
    }
}
