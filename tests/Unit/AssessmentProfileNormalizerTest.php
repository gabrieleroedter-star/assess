<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\AssessmentInput;
use App\Services\AssessmentProfileNormalizer;
use PHPUnit\Framework\TestCase;

class AssessmentProfileNormalizerTest extends TestCase
{
    public function test_it_normalizes_adpersonam_soll_ist_rows(): void
    {
        $input = new AssessmentInput([
            'text' => <<<'TEXT'
adPersonam Soll-Profil:
Belastbarkeit 73, Sozialmotivation 87, Leistungsmotivation 93

adPersonam Ist-Profil:
Belastbarkeit 83, Sozialmotivation 80, Leistungsmotivation 90
TEXT,
            'detected_instruments' => ['adpersonam'],
        ]);

        $profiles = (new AssessmentProfileNormalizer)->normalize($input);

        $this->assertSame('adpersonam', $profiles[0]['instrument']);
        $this->assertSame('adpersonam_profile_v1', $profiles[0]['normalized_data']['schema']);
        $this->assertSame(10, $profiles[0]['normalized_data']['role_fit_rows'][0]['delta']);
        $this->assertSame('uebertrifft', $profiles[0]['normalized_data']['role_fit_rows'][0]['judgement']);
        $this->assertSame(-7, $profiles[0]['normalized_data']['role_fit_rows'][1]['delta']);
    }

    public function test_it_normalizes_hogan_hbri_percentile(): void
    {
        $input = new AssessmentInput([
            'text' => 'Hogan HBRI 92. Perzentil, Soziale Umgaenglichkeit niedrig.',
            'detected_instruments' => ['hogan'],
        ]);

        $profiles = (new AssessmentProfileNormalizer)->normalize($input);

        $this->assertSame('hogan_profile_v1', $profiles[0]['normalized_data']['schema']);
        $this->assertSame(92, $profiles[0]['normalized_data']['cognitive']['hbri_percentile']);
        $this->assertSame('critical_thinker', $profiles[0]['normalized_data']['cognitive']['interpretation_hint']);
    }

    public function test_it_normalizes_hogan_flash_hpi_hds_and_mvpi_scores(): void
    {
        $input = new AssessmentInput([
            'text' => <<<'TEXT'
FLASH
Hogan Personality Inventory
Ausgeglichenheit 53
Ambition 22
Soziale Umgänglichkeit 31
Einfühlungsvermögen 14
Besonnenheit 68
Wissbegierde 40
Lernansatz 12
Hogan Development Survey
Passiver Widerstand 83
Dienstbeflissen 91
Motives, Values, Preferences Inventory
Profitstreben 79
Verbundenheit 9
TEXT,
            'detected_instruments' => ['hogan'],
        ]);

        $profiles = (new AssessmentProfileNormalizer)->normalize($input);
        $hogan = $profiles[0]['normalized_data'];

        $this->assertTrue($hogan['reports']['flash']);
        $this->assertSame(31, $hogan['hpi']['scores']['Soziale Umgänglichkeit']);
        $this->assertSame(22, $hogan['hpi']['low']['Ambition']);
        $this->assertSame(83, $hogan['hds']['moderate_risks']['Passiver Widerstand']);
        $this->assertSame(91, $hogan['hds']['high_risks']['Dienstbeflissen']);
        $this->assertSame(79, $hogan['mvpi']['drivers']['Profitstreben']);
        $this->assertNotEmpty($hogan['interpretation_signals']);
    }

    public function test_it_normalizes_bip_profile_mean_scores(): void
    {
        $input = new AssessmentInput([
            'text' => <<<'TEXT'
Leistungsmotivation 4.07 Gestaltungsmotivation 4.08 Führungsmotivation 4.93
Arbeitsverhalten Gewissenhaftigkeit 4.50 Flexibilität 4.43 Handlungsorientierung 5.07
Sensitivität 5.58 Kontaktfähigkeit 5.19 Soziabilität 4.73 Teamorientierung 4.77 Durchsetzungsstärke 4.83
Psychische Konstitution Emotionale Stabilität 4.91 Belastbarkeit 5.00 Selbstbewusstsein 4.13
TEXT,
            'detected_instruments' => ['bip'],
        ]);

        $profiles = (new AssessmentProfileNormalizer)->normalize($input);
        $bip = $profiles[0]['normalized_data'];

        $this->assertSame('bip_profile_v1', $bip['schema']);
        $this->assertSame(5.07, $bip['scores']['Handlungsorientierung']);
        $this->assertSame(5.0, $bip['high_scores']['Belastbarkeit']);
        $this->assertArrayHasKey('Führungsmotivation', $bip['high_scores']);
        $this->assertNotEmpty($bip['interpretation_signals']);
    }

    public function test_it_derives_adpersonam_soll_profile_from_questionnaire_items(): void
    {
        $input = new AssessmentInput([
            'text' => <<<'TEXT'
adPersonam Soll-Profil:
Extremsituationen aushalten 5
Dauerhaften Stress aushalten 4
Guter Umgang mit Stress 4
Misserfolge verarbeiten 4
Beruflichen und privaten Stress trennen 3
Ausgeglichenheit 4
Ehrgeiz 5
Wetteifer 4
Ausdauer 5
Zielorientiert 5
Ergebnisorientiert 5
Erfolgsorientiert 5
Diszipliniert 5
Gründlich 4
Analytisch 5
Zuverlässig 5
Strukturiert 5

adPersonam Ist-Profil:
Belastbarkeit 83
Leistungsmotivation 90
Stabiler - Verantwortungsbewusster 96
TEXT,
            'detected_instruments' => ['adpersonam'],
        ]);

        $profiles = (new AssessmentProfileNormalizer)->normalize($input);
        $adPersonam = $profiles[0]['normalized_data'];

        $this->assertSame('adpersonam_profile_v1', $adPersonam['schema']);
        $this->assertSame(75, $adPersonam['derived_soll_profile']['Belastbarkeit']);
        $this->assertSame(75, $adPersonam['soll_profile']['derived_profile']['Belastbarkeit']);
        $this->assertSame(96, $adPersonam['derived_soll_profile']['Leistungsmotivation']);
        $this->assertSame(93, $adPersonam['derived_soll_profile']['Stabiler - Verantwortungsbewusster']);
        $this->assertSame(8, $adPersonam['role_fit_rows'][0]['delta']);
        $this->assertNotEmpty($adPersonam['interpretation_signals']);
    }

    public function test_it_normalizes_role_profile_schema_and_competency_requirements(): void
    {
        $input = new AssessmentInput([
            'text' => 'Rolle verlangt internationale Steuerung, Stakeholder-Mobilisierung, Transformation, Fuehrung an Schnittstellen und Umsetzung.',
            'detected_instruments' => ['role_profile'],
        ]);

        $profiles = (new AssessmentProfileNormalizer)->normalize($input);
        $role = $profiles[0]['normalized_data'];

        $this->assertSame('role_profile_v1', $role['schema']);
        $this->assertContains('stakeholder', $role['requirement_signals']);
        $this->assertContains('Analytik & Strategie', $role['leadership_competency_requirements']['competencies']);
        $this->assertContains('Inspirationskraft', $role['leadership_competency_requirements']['competencies']);
        $this->assertContains('Durchsetzungsstaerke', $role['leadership_competency_requirements']['competencies']);
    }
}
