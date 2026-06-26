<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\GenerateLeadershipAssessmentDraft;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReportDraftResource;
use App\Models\CaseFile;
use Illuminate\Http\JsonResponse;

class AssessmentDraftController extends Controller
{
    use AuthorizesInternalApi;

    public function store(CaseFile $caseFile, GenerateLeadershipAssessmentDraft $generateDraft): ReportDraftResource
    {
        $this->authorizeInternal('generateAssessment', $caseFile);

        return ReportDraftResource::make($generateDraft($caseFile));
    }

    public function show(CaseFile $caseFile): ReportDraftResource|JsonResponse
    {
        $this->authorizeInternal('view', $caseFile);

        $draft = $caseFile->reportDraft()->first();

        if (! $draft) {
            return response()->json([
                'message' => 'Noch kein Assessment-Draft fuer diesen Case vorhanden.',
            ], 404);
        }

        return ReportDraftResource::make($draft);
    }
}
