<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\RunResearchSearch;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class ResearchRunController extends Controller
{
    use AuthorizesInternalApi;

    public function store(CaseFile $caseFile, RunResearchSearch $runResearchSearch): JsonResponse
    {
        $this->authorizeInternal('manageResearch', $caseFile);

        try {
            return response()->json([
                'data' => $runResearchSearch($caseFile),
            ], 201);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'status' => 'provider_not_configured',
            ], 501);
        }
    }
}
