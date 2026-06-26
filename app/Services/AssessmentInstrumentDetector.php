<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;

class AssessmentInstrumentDetector
{
    /**
     * @return list<string>
     */
    public function detect(string $text): array
    {
        $normalized = Str::lower($text);
        $detected = [];

        if (Str::contains($normalized, ['hogan', 'hbri', 'hpi', 'hds', 'mvpi', 'flash'])) {
            $detected[] = 'hogan';
        }

        if (Str::contains($normalized, ['bip', 'bochumer inventar', 'berufsbezogene persönlichkeitsbeschreibung', 'berufsbezogene persoenlichkeitsbeschreibung'])) {
            $detected[] = 'bip';
        }

        if (Str::contains($normalized, ['linc profiler', 'linc personality profiler', 'linc', 'character strengths', 'motive', 'kompetenzprofil linc'])) {
            $detected[] = 'linc';
        }

        if (Str::contains($normalized, ['adpersonam', 'ad personam', 'psychoneural', 'psychoneural', 'soll-profil', 'sollprofil'])) {
            $detected[] = 'adpersonam';
        }

        if (Str::contains($normalized, ['soll', 'anforderung', 'zielrolle', 'jobprofil', 'rollenprofil'])) {
            $detected[] = 'role_profile';
        }

        return array_values(array_unique($detected));
    }
}
