<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\AssessmentInstrumentDetector;
use PHPUnit\Framework\TestCase;

class AssessmentInstrumentDetectorTest extends TestCase
{
    public function test_it_detects_hogan_bip_adpersonam_and_role_profile_signals(): void
    {
        $detected = (new AssessmentInstrumentDetector)->detect(
            'Hogan HBRI und BIP liegen vor. Das adPersonam Soll-Profil beschreibt die Zielrolle. LINC Profiler optional.',
        );

        $this->assertSame(['hogan', 'bip', 'linc', 'adpersonam', 'role_profile'], $detected);
    }
}
