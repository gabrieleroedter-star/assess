<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\AssessmentInput;
use App\Models\AssessmentProfile;
use App\Models\CaseFile;
use App\Services\AssessmentProfileNormalizer;
use Illuminate\Support\Collection;

class NormalizeAssessmentProfiles
{
    public function __construct(
        private readonly AssessmentProfileNormalizer $normalizer,
    ) {}

    /**
     * @return Collection<int, AssessmentProfile>
     */
    public function __invoke(CaseFile $caseFile)
    {
        $caseFile->load('assessmentInputs');

        return $caseFile->assessmentInputs
            ->flatMap(function ($input) {
                return collect($this->normalizer->normalize($input))
                    ->filter(fn (array $profile) => $this->shouldPersistProfile($input, $profile['instrument']))
                    ->map(function (array $profile) use ($input) {
                        return AssessmentProfile::query()->updateOrCreate(
                            [
                                'assessment_input_id' => $input->id,
                                'instrument' => $profile['instrument'],
                            ],
                            [
                                'case_file_id' => $input->case_file_id,
                                'normalized_data' => $profile['normalized_data'],
                                'confidence' => $profile['confidence'],
                                'notes' => $profile['notes'],
                            ],
                        );
                    });
            })
            ->values();
    }

    private function shouldPersistProfile(AssessmentInput $input, string $instrument): bool
    {
        $kind = $input->kind?->value;

        if (in_array($kind, ['hogan', 'bip', 'adpersonam', 'role_profile'], true)) {
            return $kind === $instrument;
        }

        return in_array($instrument, ['hogan', 'bip', 'adpersonam', 'role_profile'], true);
    }
}
