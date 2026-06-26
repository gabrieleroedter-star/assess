<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\ExportBackgroundCheckReport;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBackgroundCheckExportRequest;
use App\Http\Resources\BackgroundCheckExportResource;
use App\Models\BackgroundCheckExport;
use App\Models\CaseFile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackgroundCheckExportController extends Controller
{
    use AuthorizesInternalApi;

    public function store(StoreBackgroundCheckExportRequest $request, CaseFile $caseFile, ExportBackgroundCheckReport $exportReport): BackgroundCheckExportResource
    {
        $this->authorizeInternal('exportBackgroundCheck', $caseFile);

        return BackgroundCheckExportResource::make($exportReport($caseFile, $request->validated()));
    }

    public function download(CaseFile $caseFile, BackgroundCheckExport $backgroundCheckExport): StreamedResponse|Response
    {
        $this->authorizeInternal('view', $backgroundCheckExport);

        abort_unless($backgroundCheckExport->case_file_id === $caseFile->id, 404);
        abort_unless(Storage::disk('local')->exists($backgroundCheckExport->file_path), 404);

        return Storage::disk('local')->download(
            $backgroundCheckExport->file_path,
            $backgroundCheckExport->file_name,
            ['Content-Type' => 'application/pdf'],
        );
    }
}
