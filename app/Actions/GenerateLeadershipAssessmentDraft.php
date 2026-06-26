<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use App\Services\AssessmentDraftIntelligence;
use App\Services\AssessmentReadinessChecklist;

class GenerateLeadershipAssessmentDraft
{
    public function __construct(
        private readonly NormalizeAssessmentProfiles $normalizeAssessmentProfiles,
        private readonly AssessmentDraftIntelligence $draftIntelligence,
        private readonly AssessmentReadinessChecklist $readinessChecklist,
    ) {}

    public function __invoke(CaseFile $caseFile): ReportDraft
    {
        ($this->normalizeAssessmentProfiles)($caseFile);
        $caseFile->load(['assessmentInputs', 'assessmentProfiles']);

        $detected = $caseFile->assessmentInputs
            ->flatMap(fn ($input) => $input->detected_instruments ?? [])
            ->unique()
            ->values()
            ->all();

        $missing = collect(['hogan', 'bip', 'adpersonam', 'role_profile'])
            ->reject(fn (string $required) => in_array($required, $detected, true))
            ->values()
            ->all();

        $readiness = count($missing) === 0 ? 'ready_for_review' : 'incomplete';
        $intelligence = $this->draftIntelligence->synthesize($caseFile->assessmentProfiles, $missing);
        $checklist = $this->readinessChecklist->build($detected, $missing);

        return $caseFile->reportDraft()->create([
            'status' => 'draft',
            'readiness' => $readiness,
            'detected_instruments' => $detected,
            'missing_inputs' => $missing,
            'sections' => $this->sectionsFor($caseFile, $detected, $missing, $intelligence, $checklist),
            'assumptions' => [
                'Alle Inputs gelten als bereits anonymisiert.',
                'B3 normalisiert erste Hogan-, BIP-, adPersonam- und Rollenprofil-Signale regelbasiert.',
                'Psychometrische Tiefeninterpretation bleibt human-in-the-loop und wird nicht automatisch finalisiert.',
            ],
            'warnings' => $missing
                ? ['Finale Empfehlung bleibt gesperrt, bis Soll-Profil, Rolle und mindestens zwei Instrumente belastbar vorliegen.']
                : $intelligence['red_flags'],
        ]);
    }

    /**
     * @param  list<string>  $detected
     * @param  list<string>  $missing
     * @param  array<string, mixed>  $intelligence
     * @param  list<array{id: string, label: string, status: string, detail: string}>  $checklist
     * @return array<int, array<string, mixed>>
     */
    private function sectionsFor(CaseFile $caseFile, array $detected, array $missing, array $intelligence, array $checklist): array
    {
        $profiles = $caseFile->assessmentProfiles
            ->map(fn ($profile) => [
                'instrument' => $profile->instrument,
                'confidence' => $profile->confidence,
                'normalized_data' => $profile->normalized_data,
            ])
            ->values()
            ->all();

        return [
            [
                'number' => '01',
                'title' => 'Management Summary & Empfehlung',
                'status' => $missing ? 'vorbereitet' : 'befuellbar',
                'content' => [
                    ...$intelligence['executive_overview'],
                    'subject_key' => $caseFile->subject_key,
                    'role' => $caseFile->role,
                    'detected' => $detected,
                    'recommendation' => $intelligence['recommendation'],
                ],
            ],
            [
                'number' => '02',
                'title' => 'Datenbasis und Instrumente',
                'status' => 'befuellbar',
                'content' => [
                    'detected' => $detected,
                    'missing' => $missing,
                    'readiness_checklist' => $checklist,
                    'normalized_profiles' => $profiles,
                ],
            ],
            [
                'number' => '03',
                'title' => 'Führungskompetenzen, Red Flags und offene Fragen',
                'status' => 'befuellbar',
                'content' => [
                    'recommendation' => $intelligence['recommendation'],
                    'hogan_interpretation' => $intelligence['hogan_interpretation'],
                    'bip_interpretation' => $intelligence['bip_interpretation'],
                    'adpersonam_interpretation' => $intelligence['adpersonam_interpretation'],
                    'competencies' => $intelligence['competencies'],
                    'red_flags' => $intelligence['red_flags'],
                    'open_questions' => $intelligence['open_questions'],
                    'development_support' => $intelligence['development_support'],
                    'strengths_and_development_fields' => $intelligence['strengths_and_development_fields'],
                    'feedback_guides' => $intelligence['feedback_guides'],
                ],
            ],
        ];
    }
}
