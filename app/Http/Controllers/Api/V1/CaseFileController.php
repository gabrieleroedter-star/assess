<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateCaseFile;
use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreCaseFileRequest;
use App\Http\Resources\CaseFileResource;
use App\Models\CaseFile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CaseFileController extends Controller
{
    use AuthorizesInternalApi;

    public function index(): AnonymousResourceCollection
    {
        $this->authorizeInternal('viewAny', CaseFile::class);

        return CaseFileResource::collection(
            CaseFile::query()
                ->withCount('assessmentInputs')
                ->latest()
                ->paginate(25),
        );
    }

    public function store(StoreCaseFileRequest $request, CreateCaseFile $createCaseFile): CaseFileResource
    {
        $this->authorizeInternal('create', CaseFile::class);

        return CaseFileResource::make($createCaseFile($request->validated()));
    }

    public function show(CaseFile $caseFile): CaseFileResource
    {
        $this->authorizeInternal('view', $caseFile);

        return CaseFileResource::make($caseFile->loadCount('assessmentInputs'));
    }
}
