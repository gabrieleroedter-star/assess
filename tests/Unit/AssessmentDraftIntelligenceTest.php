<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\AssessmentProfile;
use App\Services\AssessmentDraftIntelligence;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class AssessmentDraftIntelligenceTest extends TestCase
{
    public function test_it_synthesizes_recommendation_competencies_and_open_questions(): void
    {
        $profiles = new Collection([
            new AssessmentProfile([
                'instrument' => 'role_profile',
                'normalized_data' => [
                    'requirement_signals' => ['international', 'stakeholder', 'mobilisierung', 'umsetzung'],
                ],
                'confidence' => 0.60,
            ]),
            new AssessmentProfile([
                'instrument' => 'hogan',
                'normalized_data' => [
                    'cognitive' => ['hbri_percentile' => 92],
                    'scale_signals' => ['Soziale Umgaenglichkeit'],
                ],
                'confidence' => 0.75,
            ]),
            new AssessmentProfile([
                'instrument' => 'bip',
                'normalized_data' => [
                    'work_style_signals' => ['Handlungsorientierung', 'Gewissenhaftigkeit'],
                ],
                'confidence' => 0.65,
            ]),
            new AssessmentProfile([
                'instrument' => 'adpersonam',
                'normalized_data' => [
                    'role_fit_rows' => [
                        [
                            'dimension' => 'Belastbarkeit',
                            'soll' => 73,
                            'ist' => 83,
                            'delta' => 10,
                            'judgement' => 'uebertrifft',
                        ],
                    ],
                ],
                'confidence' => 0.80,
            ]),
        ]);

        $result = (new AssessmentDraftIntelligence)->synthesize($profiles, []);

        $this->assertSame('Ja', $result['recommendation']);
        $this->assertCount(7, $result['competencies']);
        $this->assertSame('Analytik & Strategie', $result['competencies'][0]['competence']);
        $this->assertSame('Fuehrungspotenzial vorhanden - mit klarer Entwicklungsperspektive', $result['executive_overview']['headline']);
        $this->assertCount(3, $result['executive_overview']['key_metrics']);
        $this->assertCount(4, $result['executive_overview']['synthesis_blocks']);
        $this->assertArrayHasKey('client', $result['feedback_guides']);
        $this->assertArrayHasKey('assessed_person', $result['feedback_guides']);
        $this->assertArrayHasKey('client_talking_points', $result['feedback_guides']);
        $this->assertArrayHasKey('assessed_person_talking_points', $result['feedback_guides']);
        $this->assertArrayHasKey('strengths', $result['strengths_and_development_fields']);
        $this->assertArrayHasKey('development_fields', $result['strengths_and_development_fields']);
        $this->assertNotEmpty($result['open_questions']);
    }

    public function test_missing_inputs_block_final_positive_recommendation(): void
    {
        $result = (new AssessmentDraftIntelligence)->synthesize(new Collection, ['adpersonam']);

        $this->assertSame('Nein, ausser', $result['recommendation']);
        $this->assertNotEmpty($result['red_flags']);
    }

    public function test_it_synthesizes_structured_hogan_flash_risks(): void
    {
        $profiles = new Collection([
            new AssessmentProfile([
                'instrument' => 'hogan',
                'normalized_data' => [
                    'reports' => ['flash' => true, 'hpi' => true, 'hds' => true, 'mvpi' => true, 'hbri' => false],
                    'hpi' => [
                        'scores' => ['Soziale Umgänglichkeit' => 31],
                        'low' => ['Soziale Umgänglichkeit' => 31],
                        'high' => [],
                    ],
                    'hds' => [
                        'scores' => ['Passiver Widerstand' => 83, 'Dienstbeflissen' => 91],
                        'moderate_risks' => ['Passiver Widerstand' => 83],
                        'high_risks' => ['Dienstbeflissen' => 91],
                    ],
                    'mvpi' => [
                        'scores' => ['Profitstreben' => 79],
                        'drivers' => ['Profitstreben' => 79],
                    ],
                    'interpretation_signals' => ['Zurueckhaltende soziale Sichtbarkeit; Mobilisierungswirkung aktiv entwickeln.'],
                    'scale_signals' => ['Soziale Umgänglichkeit'],
                ],
                'confidence' => 0.82,
            ]),
        ]);

        $result = (new AssessmentDraftIntelligence)->synthesize($profiles, []);

        $this->assertSame(91, $result['hogan_interpretation']['hds_risks']['high']['Dienstbeflissen']);
        $this->assertContains('Hogan HDS: hohes Derailment-Risiko Dienstbeflissen (91).', $result['red_flags']);
        $this->assertSame('Zu pruefen', $result['competencies'][4]['level']);
        $this->assertSame('Kommunikation & Sichtbarkeit', $result['competencies'][6]['competence']);
    }

    public function test_it_synthesizes_structured_bip_scores(): void
    {
        $profiles = new Collection([
            new AssessmentProfile([
                'instrument' => 'bip',
                'normalized_data' => [
                    'work_style_signals' => ['Handlungsorientierung', 'Gewissenhaftigkeit'],
                    'scores' => [
                        'Handlungsorientierung' => 5.07,
                        'Gewissenhaftigkeit' => 4.50,
                        'Belastbarkeit' => 5.00,
                    ],
                    'high_scores' => ['Handlungsorientierung' => 5.07, 'Belastbarkeit' => 5.00],
                    'low_scores' => [],
                    'interpretation_signals' => ['BIP Handlungsorientierung 5.07: ausgepraegte Selbstbeschreibung.'],
                ],
                'confidence' => 0.82,
            ]),
        ]);

        $result = (new AssessmentDraftIntelligence)->synthesize($profiles, []);

        $this->assertSame(5.07, $result['bip_interpretation']['high_scores']['Handlungsorientierung']);
        $this->assertSame('Hoch', $result['competencies'][1]['level']);
        $this->assertStringContainsString('Handlungsorientierung 5.07', $result['competencies'][1]['finding']);
    }

    public function test_competency_matrix_integrates_hogan_bip_adpersonam_and_role_evidence(): void
    {
        $profiles = new Collection([
            new AssessmentProfile([
                'instrument' => 'role_profile',
                'normalized_data' => [
                    'requirement_signals' => ['international', 'strategie', 'umsetzung', 'fuehrung', 'mobilisierung'],
                ],
                'confidence' => 0.60,
            ]),
            new AssessmentProfile([
                'instrument' => 'hogan',
                'normalized_data' => [
                    'cognitive' => ['hbri_percentile' => 92],
                    'hpi' => [
                        'scores' => [
                            'Wissbegierde' => 40,
                            'Soziale Umgänglichkeit' => 31,
                            'Ambition' => 22,
                            'Einfühlungsvermögen' => 14,
                        ],
                    ],
                    'mvpi' => ['scores' => ['Anerkennung' => 61]],
                    'hds' => ['scores' => ['Passiver Widerstand' => 83]],
                    'scale_signals' => ['Soziale Umgänglichkeit'],
                ],
                'confidence' => 0.82,
            ]),
            new AssessmentProfile([
                'instrument' => 'bip',
                'normalized_data' => [
                    'work_style_signals' => ['Handlungsorientierung', 'Gewissenhaftigkeit', 'Führungsmotivation'],
                    'scores' => [
                        'Handlungsorientierung' => 5.07,
                        'Gewissenhaftigkeit' => 4.50,
                        'Führungsmotivation' => 4.93,
                        'Durchsetzungsstärke' => 4.83,
                    ],
                ],
                'confidence' => 0.82,
            ]),
            new AssessmentProfile([
                'instrument' => 'adpersonam',
                'normalized_data' => [
                    'role_fit_rows' => [
                        ['dimension' => 'Belastbarkeit', 'soll' => 75, 'ist' => 83, 'delta' => 8, 'judgement' => 'uebertrifft'],
                        ['dimension' => 'Machtmotivation', 'soll' => 70, 'ist' => 75, 'delta' => 5, 'judgement' => 'erfuellt'],
                    ],
                ],
                'confidence' => 0.84,
            ]),
        ]);

        $result = (new AssessmentDraftIntelligence)->synthesize($profiles, []);
        $competencies = collect($result['competencies'])->keyBy('competence');

        $this->assertStringContainsString('Hogan HBRI 92', $competencies['Analytik & Strategie']['finding']);
        $this->assertStringContainsString('BIP Handlungsorientierung 5.07', $competencies['Umsetzungskraft']['finding']);
        $this->assertStringContainsString('adPersonam Machtmotivation', $competencies['Durchsetzungsstaerke']['finding']);
        $this->assertNotEmpty($competencies['Durchsetzungsstaerke']['evidence']);
        $this->assertSame(['Hogan', 'BIP', 'adPersonam'], $competencies['Durchsetzungsstaerke']['evidence_sources']);
        $this->assertSame('hoch', $competencies['Durchsetzungsstaerke']['confidence']);
        $this->assertNotEmpty($result['strengths_and_development_fields']['strengths']);
        $this->assertNotEmpty($result['feedback_guides']['client_talking_points']);
    }

    public function test_it_marks_cross_instrument_consistency_checks(): void
    {
        $profiles = new Collection([
            new AssessmentProfile([
                'instrument' => 'role_profile',
                'normalized_data' => [
                    'requirement_signals' => ['stakeholder', 'mobilisierung', 'transformation'],
                ],
                'confidence' => 0.60,
            ]),
            new AssessmentProfile([
                'instrument' => 'hogan',
                'normalized_data' => [
                    'hpi' => [
                        'scores' => [
                            'Soziale Umgänglichkeit' => 22,
                        ],
                    ],
                ],
                'confidence' => 0.82,
            ]),
            new AssessmentProfile([
                'instrument' => 'bip',
                'normalized_data' => [
                    'scores' => [
                        'Durchsetzungsstärke' => 5.10,
                        'Führungsmotivation' => 5.00,
                    ],
                ],
                'confidence' => 0.82,
            ]),
            new AssessmentProfile([
                'instrument' => 'adpersonam',
                'normalized_data' => [
                    'role_fit_rows' => [
                        ['dimension' => 'Machtmotivation', 'soll' => 82, 'ist' => 68, 'delta' => -14, 'judgement' => 'kritische_luecke'],
                        ['dimension' => 'Sozialmotivation', 'soll' => 88, 'ist' => 76, 'delta' => -12, 'judgement' => 'kritische_luecke'],
                    ],
                ],
                'confidence' => 0.84,
            ]),
        ]);

        $result = (new AssessmentDraftIntelligence)->synthesize($profiles, []);

        $this->assertCount(3, $result['consistency_checks']);
        $this->assertStringContainsString('Durchsetzungsstaerke', $result['consistency_checks'][0]);
        $this->assertStringContainsString('Mitarbeiterfuehrung', $result['consistency_checks'][1]);
        $this->assertStringContainsString('Sichtbarkeit', $result['consistency_checks'][2]);
        $this->assertContains(
            'Wie erklaert sich die Differenz zwischen Selbstbeschreibung, Persoenlichkeitsprofil und Soll-/Ist-Abgleich in den markierten Konsistenzpunkten?',
            $result['open_questions'],
        );
    }

    public function test_it_synthesizes_structured_adpersonam_role_fit(): void
    {
        $profiles = new Collection([
            new AssessmentProfile([
                'instrument' => 'adpersonam',
                'normalized_data' => [
                    'role_fit_rows' => [
                        [
                            'dimension' => 'Belastbarkeit',
                            'soll' => 75,
                            'ist' => 83,
                            'delta' => 8,
                            'judgement' => 'uebertrifft',
                        ],
                        [
                            'dimension' => 'Sozialmotivation',
                            'soll' => 90,
                            'ist' => 78,
                            'delta' => -12,
                            'judgement' => 'kritische_luecke',
                        ],
                    ],
                    'derived_soll_profile' => ['Belastbarkeit' => 75, 'Sozialmotivation' => 90],
                    'questionnaire_scores' => ['Extremsituationen aushalten' => 5],
                    'average_delta' => -2,
                    'interpretation_signals' => [
                        'adPersonam Belastbarkeit: ueber Soll; als Rollenstaerke nutzbar.',
                        'adPersonam Sozialmotivation: kritische Soll/Ist-Luecke; vor Entscheidung klaeren.',
                    ],
                ],
                'confidence' => 0.84,
            ]),
        ]);

        $result = (new AssessmentDraftIntelligence)->synthesize($profiles, []);

        $this->assertSame(['Belastbarkeit'], $result['adpersonam_interpretation']['strengths']);
        $this->assertSame(['Sozialmotivation'], $result['adpersonam_interpretation']['gaps']);
        $this->assertContains('Kritische Soll/Ist-Luecke bei Sozialmotivation.', $result['red_flags']);
        $this->assertSame('Nein, ausser', $result['recommendation']);
    }
}
