<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateResearchSubject;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreResearchSubjectRequest;
use App\Http\Resources\ResearchSubjectResource;
use App\Models\CaseFile;
use Illuminate\Http\JsonResponse;

class ResearchSubjectController extends Controller
{
    use AuthorizesInternalApi;

    public function store(StoreResearchSubjectRequest $request, CaseFile $caseFile, CreateResearchSubject $createResearchSubject): ResearchSubjectResource
    {
        $this->authorizeInternal('manageResearch', $caseFile);

        return ResearchSubjectResource::make($createResearchSubject($caseFile, $request->validated()));
    }

    public function show(CaseFile $caseFile): ResearchSubjectResource|JsonResponse
    {
        $this->authorizeInternal('view', $caseFile);

        $subject = $caseFile->researchSubject()->first();

        if (! $subject) {
            return response()->json([
                'message' => 'Noch kein Background-Check-Subjekt fuer diesen Case vorhanden.',
            ], 404);
        }

        return ResearchSubjectResource::make($subject);
    }
}
