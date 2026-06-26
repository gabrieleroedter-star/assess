<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\AuthorizesInternalApi;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnonymizationKeyRequest;
use App\Http\Resources\AnonymizationKeyEntryResource;
use App\Models\CaseFile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class AnonymizationKeyController extends Controller
{
    use AuthorizesInternalApi;

    public function index(CaseFile $caseFile): AnonymousResourceCollection
    {
        $this->authorizeInternal('view', $caseFile);

        return AnonymizationKeyEntryResource::collection(
            $caseFile->anonymizationKeyEntries()->orderBy('entity_type')->orderBy('replacement_value')->get(),
        );
    }

    public function store(StoreAnonymizationKeyRequest $request, CaseFile $caseFile): AnonymousResourceCollection
    {
        $this->authorizeInternal('update', $caseFile);

        $entries = DB::transaction(function () use ($caseFile, $request) {
            $caseFile->anonymizationKeyEntries()->delete();

            foreach ($request->validated('entries') as $entry) {
                $caseFile->anonymizationKeyEntries()->create([
                    'entity_type' => $entry['type'],
                    'original_value' => $entry['original'],
                    'replacement_value' => $entry['replacement'],
                    'note' => $entry['note'] ?? null,
                ]);
            }

            return $caseFile->anonymizationKeyEntries()->orderBy('entity_type')->orderBy('replacement_value')->get();
        });

        return AnonymizationKeyEntryResource::collection($entries);
    }
}
