<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\StoreResearchSource;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreResearchSourceRequest;
use App\Http\Resources\ResearchSourceResource;
use App\Models\CaseFile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ResearchSourceController extends Controller
{
    use AuthorizesInternalApi;

    public function index(CaseFile $caseFile): AnonymousResourceCollection
    {
        $this->authorizeInternal('view', $caseFile);

        return ResearchSourceResource::collection(
            $caseFile->researchSources()
                ->with('findings')
                ->latest()
                ->paginate(25),
        );
    }

    public function store(StoreResearchSourceRequest $request, CaseFile $caseFile, StoreResearchSource $storeResearchSource): ResearchSourceResource
    {
        $this->authorizeInternal('manageResearch', $caseFile);

        return ResearchSourceResource::make($storeResearchSource($caseFile, $request->validated()));
    }
}
