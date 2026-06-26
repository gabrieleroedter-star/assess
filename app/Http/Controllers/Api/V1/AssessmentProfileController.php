<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\NormalizeAssessmentProfiles;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Resources\AssessmentProfileResource;
use App\Models\CaseFile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AssessmentProfileController extends Controller
{
    use AuthorizesInternalApi;

    public function index(CaseFile $caseFile): AnonymousResourceCollection
    {
        $this->authorizeInternal('view', $caseFile);

        return AssessmentProfileResource::collection(
            $caseFile->assessmentProfiles()->latest()->get(),
        );
    }

    public function store(CaseFile $caseFile, NormalizeAssessmentProfiles $normalizeAssessmentProfiles): AnonymousResourceCollection
    {
        $this->authorizeInternal('generateAssessment', $caseFile);

        return AssessmentProfileResource::collection(
            $normalizeAssessmentProfiles($caseFile),
        );
    }
}
