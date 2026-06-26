<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\StoreAssessmentInput;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAssessmentInputRequest;
use App\Http\Resources\AssessmentInputResource;
use App\Models\CaseFile;

class AssessmentInputController extends Controller
{
    use AuthorizesInternalApi;

    public function store(
        StoreAssessmentInputRequest $request,
        CaseFile $caseFile,
        StoreAssessmentInput $storeAssessmentInput,
    ): AssessmentInputResource {
        $this->authorizeInternal('update', $caseFile);

        return AssessmentInputResource::make(
            $storeAssessmentInput($caseFile, $request->validated()),
        );
    }
}
