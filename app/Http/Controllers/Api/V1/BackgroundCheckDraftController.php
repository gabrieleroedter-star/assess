<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\GenerateBackgroundCheckDraft;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use Illuminate\Http\JsonResponse;

class BackgroundCheckDraftController extends Controller
{
    use AuthorizesInternalApi;

    public function store(CaseFile $caseFile, GenerateBackgroundCheckDraft $generateDraft): JsonResponse
    {
        $this->authorizeInternal('manageResearch', $caseFile);

        return response()->json([
            'data' => $generateDraft($caseFile),
        ], 201);
    }
}
