<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\ExportAssessmentReport;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssessmentExportRequest;
use App\Http\Resources\ReportExportResource;
use App\Models\CaseFile;
use App\Models\ReportExport;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssessmentExportController extends Controller
{
    use AuthorizesInternalApi;

    public function store(StoreAssessmentExportRequest $request, CaseFile $caseFile, ExportAssessmentReport $exportReport): ReportExportResource
    {
        $this->authorizeInternal('exportAssessment', $caseFile);

        $export = $exportReport($caseFile, $request->validated());

        return ReportExportResource::make($export);
    }

    public function download(CaseFile $caseFile, ReportExport $reportExport): StreamedResponse|Response
    {
        $this->authorizeInternal('view', $reportExport);

        abort_unless($reportExport->case_file_id === $caseFile->id, 404);
        abort_unless(Storage::disk('local')->exists($reportExport->file_path), 404);

        return Storage::disk('local')->download(
            $reportExport->file_path,
            $reportExport->file_name,
            ['Content-Type' => $this->contentType($reportExport->format)],
        );
    }

    private function contentType(string $format): string
    {
        return match ($format) {
            'pdf' => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            default => 'text/html; charset=UTF-8',
        };
    }
}
