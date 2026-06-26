<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AssessmentProfile;
use Illuminate\Support\Collection;

class AssessmentDraftIntelligence
{
    /**
     * @param  Collection<int, AssessmentProfile>  $profiles
     * @param  list<string>  $missing
     * @return array<string, mixed>
     */
    public function synthesize(Collection $profiles, array $missing): array
    {
        $profileData = $profiles
            ->mapWithKeys(fn ($profile) => [$profile->instrument => $profile->normalized_data])
            ->all();

        $competencies = $this->competencies($profileData);
        $consistencyChecks = $this->consistencyChecks($profileData);
        $redFlags = $this->redFlags($profileData, $missing);
        $openQuestions = $this->openQuestions($profileData, $missing, $redFlags, $consistencyChecks);
        $recommendation = $this->recommendation($missing, $redFlags, $competencies);
        $developmentSupport = $this->developmentSupport($competencies, $redFlags);
        $strengthsAndDevelopment = $this->strengthsAndDevelopmentFields($competencies, $redFlags, $consistencyChecks);

        return [
            'recommendation' => $recommendation,
            'executive_overview' => $this->executiveOverview($profileData, $recommendation, $competencies, $redFlags, $developmentSupport),
            'hogan_interpretation' => $this->hoganInterpretation($profileData),
            'bip_interpretation' => $this->bipInterpretation($profileData),
            'adpersonam_interpretation' => $this->adPersonamInterpretation($profileData),
            'competencies' => $competencies,
            'consistency_checks' => $consistencyChecks,
            'red_flags' => $redFlags,
            'open_questions' => $openQuestions,
            'development_support' => $developmentSupport,
            'strengths_and_development_fields' => $strengthsAndDevelopment,
            'feedback_guides' => $this->feedbackGuides($recommendation, $redFlags, $openQuestions, $developmentSupport, $strengthsAndDevelopment),
        ];
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @param  list<array<string, string>>  $competencies
     * @param  list<string>  $redFlags
     * @param  list<string>  $developmentSupport
     * @return array<string, mixed>
     */
    private function executiveOverview(array $profileData, string $recommendation, array $competencies, array $redFlags, array $developmentSupport): array
    {
        $highCompetencies = collect($competencies)->where('level', 'Hoch')->pluck('competence')->values()->all();
        $criticalCompetencies = collect($competencies)
            ->filter(fn (array $competency) => in_array($competency['level'], ['Niedrig', 'Zwiespältig', 'Offen', 'Zu pruefen'], true))
            ->pluck('competence')
            ->values()
            ->all();

        return [
            'headline' => $this->headline($recommendation, $redFlags),
            'summary' => sprintf(
                'Die vorliegende Datenbasis weist %s aus. Besonders belastbar erscheinen %s. Kritische bzw. noch zu validierende Punkte liegen bei %s.',
                $this->recommendationPhrase($recommendation),
                $highCompetencies ? implode(', ', array_slice($highCompetencies, 0, 3)) : 'den bereits erkennbaren Staerken',
                $criticalCompetencies ? implode(', ', array_slice($criticalCompetencies, 0, 3)) : 'keinen prioritaeren Entwicklungsfeldern',
            ),
            'key_metrics' => $this->keyMetrics($profileData),
            'synthesis_blocks' => [
                [
                    'title' => 'Intellektuelles Fundament',
                    'tone' => 'blue',
                    'bullets' => $this->intellectualFoundationBullets($profileData),
                ],
                [
                    'title' => 'Psychoneurale Persoenlichkeitsstruktur',
                    'tone' => 'green',
                    'bullets' => $this->personalityStructureBullets($profileData),
                ],
                [
                    'title' => 'Kritische Entwicklungsfelder',
                    'tone' => 'amber',
                    'bullets' => $redFlags ?: $this->criticalDevelopmentBullets($competencies),
                ],
                [
                    'title' => 'Entwicklungsunterstuetzung',
                    'tone' => 'purple',
                    'bullets' => $developmentSupport ?: ['Gezieltes Sparring zur Uebersetzung der Befunde in konkrete Fuehrungspraxis.'],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return list<array<string, string>>
     */
    private function competencies(array $profileData): array
    {
        $hogan = $profileData['hogan'] ?? [];
        $bip = $profileData['bip'] ?? [];
        $adPersonam = $profileData['adpersonam'] ?? [];
        $role = $profileData['role_profile'] ?? [];

        $hbri = $hogan['cognitive']['hbri_percentile'] ?? null;
        $bipSignals = $bip['work_style_signals'] ?? [];
        $roleSignals = $role['requirement_signals'] ?? [];
        $rows = $adPersonam['role_fit_rows'] ?? [];

        return [
            $this->competency(
                'Analytik & Strategie',
                $this->containsAny($roleSignals, ['strategie', 'international']) ? 'hoch' : 'mittel',
                [
                    is_int($hbri) ? "Hogan HBRI {$hbri}. Perzentil" : null,
                    $this->hoganScoreEvidence($hogan, 'hpi', 'Wissbegierde'),
                    $this->adPersonamEvidence($rows, 'Stabiler - Verantwortungsbewusster'),
                ],
                is_int($hbri) && $hbri >= 90 ? 'Hoch' : 'Mittel',
            ),
            $this->competency(
                'Umsetzungskraft',
                $this->containsAny($roleSignals, ['umsetzung', 'steuerung']) ? 'hoch' : 'mittel',
                [
                    $this->bipScoreEvidence($bip, 'Handlungsorientierung'),
                    $this->bipScoreEvidence($bip, 'Gewissenhaftigkeit'),
                    $this->adPersonamEvidence($rows, 'Leistungsmotivation'),
                    $this->adPersonamEvidence($rows, 'Stabiler - Verantwortungsbewusster'),
                ],
                $this->bipExecutionLevel($bip, $bipSignals),
            ),
            $this->competency(
                'Belastbarkeit',
                'hoch',
                [
                    $this->adPersonamEvidence($rows, 'Belastbarkeit'),
                    $this->bipScoreEvidence($bip, 'Belastbarkeit'),
                    $this->bipScoreEvidence($bip, 'Emotionale Stabilität'),
                    $this->hoganScoreEvidence($hogan, 'hpi', 'Ausgeglichenheit'),
                ],
                $this->integratedLevel([
                    $this->adPersonamLevel($rows, 'Belastbarkeit'),
                    $this->scoreLevel($bip['scores']['Belastbarkeit'] ?? null, 4.75, 3.25),
                ]),
            ),
            $this->competency(
                'Mitarbeiterfuehrung',
                $this->containsAny($roleSignals, ['fuehrung', 'führung']) ? 'hoch' : 'mittel',
                [
                    $this->bipScoreEvidence($bip, 'Führungsmotivation'),
                    $this->bipScoreEvidence($bip, 'Teamorientierung'),
                    $this->bipScoreEvidence($bip, 'Sensitivität'),
                    $this->adPersonamEvidence($rows, 'Sozialmotivation'),
                    $this->adPersonamEvidence($rows, 'Stabiler - Empathischer'),
                    $this->hoganScoreEvidence($hogan, 'hpi', 'Einfühlungsvermögen'),
                ],
                $this->integratedLevel([
                    $this->scoreLevel($bip['scores']['Führungsmotivation'] ?? null, 4.75, 3.25),
                    $this->adPersonamLevel($rows, 'Sozialmotivation'),
                    $this->adPersonamLevel($rows, 'Stabiler - Empathischer'),
                    $this->hoganLowRiskLevel($hogan, 'Einfühlungsvermögen'),
                ]),
            ),
            $this->competency(
                'Inspirationskraft',
                $this->containsAny($roleSignals, ['mobilisierung', 'stakeholder', 'transformation']) ? 'hoch' : 'mittel',
                [
                    $this->hoganScoreEvidence($hogan, 'hpi', 'Soziale Umgänglichkeit'),
                    $this->hoganScoreEvidence($hogan, 'hpi', 'Ambition'),
                    $this->hoganScoreEvidence($hogan, 'mvpi', 'Anerkennung'),
                    $this->adPersonamEvidence($rows, 'Dynamiker - Innovativer'),
                ],
                $this->integratedLevel([
                    $this->hoganLowRiskLevel($hogan, 'Soziale Umgänglichkeit'),
                    $this->hoganLowRiskLevel($hogan, 'Ambition'),
                    $this->adPersonamLevel($rows, 'Dynamiker - Innovativer'),
                ]),
            ),
            $this->competency(
                'Durchsetzungsstaerke',
                $this->containsAny($roleSignals, ['stakeholder', 'schnittstellen', 'transformation']) ? 'hoch' : 'mittel',
                [
                    $this->bipScoreEvidence($bip, 'Durchsetzungsstärke'),
                    $this->adPersonamEvidence($rows, 'Machtmotivation'),
                    $this->hoganScoreEvidence($hogan, 'hpi', 'Ambition'),
                    $this->hoganScoreEvidence($hogan, 'hds', 'Passiver Widerstand'),
                ],
                $this->integratedLevel([
                    $this->scoreLevel($bip['scores']['Durchsetzungsstärke'] ?? null, 4.75, 3.25),
                    $this->adPersonamLevel($rows, 'Machtmotivation'),
                    $this->hoganLowRiskLevel($hogan, 'Ambition'),
                ]),
            ),
            $this->competency(
                'Kommunikation & Sichtbarkeit',
                $this->containsAny($roleSignals, ['stakeholder', 'mobilisierung', 'schnittstellen']) ? 'hoch' : 'mittel',
                [
                    $this->communicationFinding($hogan),
                    $this->bipScoreEvidence($bip, 'Kontaktfähigkeit'),
                    $this->bipScoreEvidence($bip, 'Soziabilität'),
                    $this->hoganScoreEvidence($hogan, 'mvpi', 'Anerkennung'),
                ],
                $this->communicationLevel($hogan),
            ),
        ];
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @param  list<string>  $missing
     * @return list<string>
     */
    private function redFlags(array $profileData, array $missing): array
    {
        $redFlags = [];

        if ($missing) {
            $redFlags[] = 'Datenbasis unvollstaendig: '.implode(', ', $missing).'.';
        }

        $rows = $profileData['adpersonam']['role_fit_rows'] ?? [];
        foreach ($rows as $row) {
            if (($row['judgement'] ?? null) === 'kritische_luecke') {
                $redFlags[] = sprintf('Kritische Soll/Ist-Luecke bei %s.', $row['dimension']);
            }
        }

        if ($this->containsAny($profileData['role_profile']['requirement_signals'] ?? [], ['stakeholder', 'mobilisierung'])
            && ! $this->containsAny($profileData['hogan']['scale_signals'] ?? [], ['Soziale Umgaenglichkeit', 'Soziale Umgänglichkeit', 'Anerkennung'])) {
            $redFlags[] = 'Mobilisierungs- und Sichtbarkeitswirkung ist fuer die Rolle relevant, aber noch nicht ausreichend belegt.';
        }

        foreach (($profileData['hogan']['hds']['high_risks'] ?? []) as $scale => $score) {
            $redFlags[] = "Hogan HDS: hohes Derailment-Risiko {$scale} ({$score}).";
        }

        foreach (($profileData['hogan']['hds']['moderate_risks'] ?? []) as $scale => $score) {
            $redFlags[] = "Hogan HDS: moderates Druck-/Derailment-Risiko {$scale} ({$score}) pruefen.";
        }

        return array_values(array_unique($redFlags));
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return list<string>
     */
    private function consistencyChecks(array $profileData): array
    {
        $checks = [];
        $bipScores = $profileData['bip']['scores'] ?? [];
        $adPersonamRows = $profileData['adpersonam']['role_fit_rows'] ?? [];
        $hoganHpi = $profileData['hogan']['hpi']['scores'] ?? [];
        $roleSignals = $profileData['role_profile']['requirement_signals'] ?? [];

        $assertiveness = $bipScores['Durchsetzungsstärke'] ?? null;
        $powerMotivation = collect($adPersonamRows)->firstWhere('dimension', 'Machtmotivation');
        if ($this->isHighBipScore($assertiveness) && in_array($powerMotivation['judgement'] ?? null, ['knapp_unter', 'kritische_luecke'], true)) {
            $checks[] = 'Konsistenzpruefung Durchsetzungsstaerke: BIP weist hohe Durchsetzungsstaerke aus, adPersonam zeigt Machtmotivation unter Soll. Klaeren, ob Durchsetzung situativ verfuegbar ist oder im Zielkontext vermieden wird.';
        }

        $leadershipMotivation = $bipScores['Führungsmotivation'] ?? null;
        $socialMotivation = collect($adPersonamRows)->firstWhere('dimension', 'Sozialmotivation');
        if ($this->isHighBipScore($leadershipMotivation) && in_array($socialMotivation['judgement'] ?? null, ['knapp_unter', 'kritische_luecke'], true)) {
            $checks[] = 'Konsistenzpruefung Mitarbeiterfuehrung: BIP stuetzt Fuehrungsmotivation, adPersonam zeigt Sozialmotivation unter Soll. Klaeren, ob Fuehrung eher auf Aufgabe/Leistung als auf Beziehung und Bindung ausgerichtet ist.';
        }

        $socialVisibility = $hoganHpi['Soziale Umgänglichkeit'] ?? $hoganHpi['Soziale Umgaenglichkeit'] ?? null;
        if ((is_int($socialVisibility) || is_float($socialVisibility))
            && $socialVisibility <= 35
            && $this->containsAny($roleSignals, ['stakeholder', 'mobilisierung', 'schnittstellen', 'transformation'])) {
            $checks[] = 'Konsistenzpruefung Sichtbarkeit: Hogan zeigt niedrige soziale Umgaenglichkeit, waehrend das Rollenprofil Stakeholder-/Mobilisierungswirkung verlangt. Sichtbarkeit und aktive Kommunikationswirkung im Interview gezielt validieren.';
        }

        return array_values(array_unique($checks));
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @param  list<string>  $missing
     * @param  list<string>  $redFlags
     * @return list<string>
     */
    private function openQuestions(array $profileData, array $missing, array $redFlags, array $consistencyChecks): array
    {
        $questions = [];

        if ($missing) {
            $questions[] = 'Welche fehlenden Instrumente oder Rolleninformationen muessen vor einer finalen Empfehlung nachgereicht werden?';
        }

        if ($redFlags) {
            $questions[] = 'Welche konkreten Situationen belegen oder entkraeften die markierten Red Flags?';
        }

        if ($this->containsAny($profileData['role_profile']['requirement_signals'] ?? [], ['stakeholder', 'schnittstellen', 'mobilisierung'])) {
            $questions[] = 'Wie erzeugt die Person Akzeptanz bei kritischen Stakeholdern unter Zeitdruck?';
        }

        if ($consistencyChecks) {
            $questions[] = 'Wie erklaert sich die Differenz zwischen Selbstbeschreibung, Persoenlichkeitsprofil und Soll-/Ist-Abgleich in den markierten Konsistenzpunkten?';
        }

        return array_values(array_unique($questions));
    }

    /**
     * @param  list<string>  $missing
     * @param  list<string>  $redFlags
     * @param  list<array<string, string>>  $competencies
     */
    private function recommendation(array $missing, array $redFlags, array $competencies): string
    {
        if ($missing) {
            return 'Nein, ausser';
        }

        if (collect($redFlags)->contains(fn (string $flag) => str_contains($flag, 'Kritische Soll/Ist-Luecke'))) {
            return 'Nein, ausser';
        }

        $highCount = collect($competencies)->where('level', 'Hoch')->count();

        return $redFlags || $highCount < 3 ? 'Ja, aber' : 'Ja';
    }

    /**
     * @param  list<array<string, string>>  $competencies
     * @param  list<string>  $redFlags
     * @return list<string>
     */
    private function developmentSupport(array $competencies, array $redFlags): array
    {
        $support = collect($competencies)
            ->filter(fn (array $competency) => in_array($competency['level'], ['Zu pruefen', 'Offen', 'Mittel'], true))
            ->pluck('competence')
            ->take(3)
            ->values()
            ->all();

        if ($redFlags) {
            $support[] = 'Gezielte Validierung der Red Flags im Interview oder Referenzgespraech';
        }

        return array_values(array_unique($support));
    }

    /**
     * @param  list<array<string, mixed>>  $competencies
     * @param  list<string>  $redFlags
     * @param  list<string>  $consistencyChecks
     * @return array<string, list<string>>
     */
    private function strengthsAndDevelopmentFields(array $competencies, array $redFlags, array $consistencyChecks): array
    {
        $strengths = collect($competencies)
            ->filter(fn (array $competency) => ($competency['level'] ?? null) === 'Hoch')
            ->sortByDesc(fn (array $competency) => $competency['evidence_count'] ?? 0)
            ->take(4)
            ->map(fn (array $competency) => sprintf(
                '%s: %s',
                $competency['competence'] ?? 'Kompetenz',
                $competency['finding'] ?? 'belastbare Staerke aus den vorliegenden Daten',
            ))
            ->values()
            ->all();

        $developmentFields = collect($competencies)
            ->filter(fn (array $competency) => in_array($competency['level'] ?? null, ['Mittel', 'Niedrig', 'Offen', 'Zu pruefen', 'Zwiespältig'], true))
            ->take(4)
            ->map(fn (array $competency) => sprintf(
                '%s: %s',
                $competency['competence'] ?? 'Kompetenz',
                $competency['finding'] ?? 'gezielt im Rollen- und Interviewkontext validieren',
            ))
            ->values()
            ->all();

        return [
            'strengths' => $strengths ?: ['Staerken werden nach vollstaendiger Datenlage im Review final priorisiert.'],
            'development_fields' => $developmentFields ?: ['Entwicklungsfelder dienen der Absicherung im Zielkontext und werden im Feedback priorisiert.'],
            'critical_validation_points' => array_values(array_unique([...$redFlags, ...$consistencyChecks])),
        ];
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return array<string, mixed>
     */
    private function hoganInterpretation(array $profileData): array
    {
        $hogan = $profileData['hogan'] ?? [];
        $signals = $hogan['interpretation_signals'] ?? [];

        return [
            'reports' => $hogan['reports'] ?? [],
            'hpi_extremes' => [
                'low' => $hogan['hpi']['low'] ?? [],
                'high' => $hogan['hpi']['high'] ?? [],
            ],
            'hds_risks' => [
                'moderate' => $hogan['hds']['moderate_risks'] ?? [],
                'high' => $hogan['hds']['high_risks'] ?? [],
            ],
            'mvpi_drivers' => $hogan['mvpi']['drivers'] ?? [],
            'signals' => $signals,
            'summary' => $signals
                ? implode(' ', array_slice($signals, 0, 4))
                : 'Hogan-Befund liegt noch nicht ausreichend strukturiert vor.',
        ];
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return array<string, mixed>
     */
    private function bipInterpretation(array $profileData): array
    {
        $bip = $profileData['bip'] ?? [];
        $signals = $bip['interpretation_signals'] ?? [];

        return [
            'scores' => $bip['scores'] ?? [],
            'high_scores' => $bip['high_scores'] ?? [],
            'low_scores' => $bip['low_scores'] ?? [],
            'signals' => $signals,
            'summary' => $signals
                ? implode(' ', array_slice($signals, 0, 4))
                : 'BIP-Befund liegt noch nicht ausreichend strukturiert vor.',
        ];
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return array<string, mixed>
     */
    private function adPersonamInterpretation(array $profileData): array
    {
        $adPersonam = $profileData['adpersonam'] ?? [];
        $rows = $adPersonam['role_fit_rows'] ?? [];
        $signals = $adPersonam['interpretation_signals'] ?? [];

        return [
            'rows' => $rows,
            'derived_soll_profile' => $adPersonam['derived_soll_profile'] ?? [],
            'questionnaire_scores' => $adPersonam['questionnaire_scores'] ?? [],
            'average_delta' => $adPersonam['average_delta'] ?? null,
            'strengths' => collect($rows)->whereIn('judgement', ['uebertrifft', 'erfuellt'])->pluck('dimension')->values()->all(),
            'gaps' => collect($rows)->whereIn('judgement', ['knapp_unter', 'kritische_luecke'])->pluck('dimension')->values()->all(),
            'signals' => $signals,
            'summary' => $signals
                ? implode(' ', array_slice($signals, 0, 4))
                : 'adPersonam-Befund liegt noch nicht ausreichend strukturiert vor.',
        ];
    }

    /**
     * @param  list<string|null>  $evidence
     * @return array<string, mixed>
     */
    private function competency(string $competence, string $requirement, array $evidence, string $level): array
    {
        $cleanEvidence = collect($evidence)
            ->filter(fn (?string $item) => is_string($item) && $item !== '')
            ->values()
            ->all();

        return [
            'competence' => $competence,
            'requirement' => $requirement,
            'finding' => $cleanEvidence
                ? implode(' | ', array_slice($cleanEvidence, 0, 4))
                : 'Noch keine belastbare Evidenz aus den hochgeladenen Profilen erkannt.',
            'level' => $level,
            'evidence' => $cleanEvidence,
            'evidence_sources' => $this->evidenceSources($cleanEvidence),
            'evidence_count' => count($cleanEvidence),
            'confidence' => $this->evidenceConfidence($cleanEvidence),
        ];
    }

    /**
     * @param  list<string>  $evidence
     * @return list<string>
     */
    private function evidenceSources(array $evidence): array
    {
        $sources = [];

        foreach ($evidence as $item) {
            if (str_starts_with($item, 'Hogan')) {
                $sources[] = 'Hogan';
            }

            if (str_starts_with($item, 'BIP')) {
                $sources[] = 'BIP';
            }

            if (str_starts_with($item, 'adPersonam')) {
                $sources[] = 'adPersonam';
            }
        }

        $uniqueSources = array_values(array_unique($sources));

        return array_values(array_filter(
            ['Hogan', 'BIP', 'adPersonam'],
            fn (string $source): bool => in_array($source, $uniqueSources, true),
        ));
    }

    /**
     * @param  list<string>  $evidence
     */
    private function evidenceConfidence(array $evidence): string
    {
        $sourceCount = count($this->evidenceSources($evidence));

        return match (true) {
            $sourceCount >= 3 => 'hoch',
            $sourceCount === 2 => 'mittel',
            $sourceCount === 1 => 'niedrig',
            default => 'offen',
        };
    }

    /**
     * @param  list<string>  $levels
     */
    private function integratedLevel(array $levels): string
    {
        $levels = collect($levels)
            ->filter(fn (string $level) => ! in_array($level, ['Offen', ''], true))
            ->values();

        if ($levels->contains('Niedrig')) {
            return 'Niedrig';
        }

        if ($levels->contains('Zu pruefen')) {
            return 'Zu pruefen';
        }

        if ($levels->contains('Mittel')) {
            return $levels->contains('Hoch') ? 'Mittel' : 'Mittel';
        }

        return $levels->contains('Hoch') ? 'Hoch' : 'Offen';
    }

    private function scoreLevel(mixed $score, float $highThreshold, float $lowThreshold): string
    {
        if (! is_int($score) && ! is_float($score)) {
            return 'Offen';
        }

        if ($score >= $highThreshold) {
            return 'Hoch';
        }

        if ($score <= $lowThreshold) {
            return 'Niedrig';
        }

        return 'Mittel';
    }

    private function isHighBipScore(mixed $score): bool
    {
        return (is_int($score) || is_float($score)) && $score >= 4.75;
    }

    /**
     * @param  array<string, mixed>  $bip
     */
    private function bipScoreEvidence(array $bip, string $dimension): ?string
    {
        $score = $bip['scores'][$dimension] ?? null;

        if (! is_int($score) && ! is_float($score)) {
            return null;
        }

        return "BIP {$dimension} {$score}";
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function adPersonamEvidence(array $rows, string $dimension): ?string
    {
        $row = collect($rows)->firstWhere('dimension', $dimension);

        if (! $row) {
            return null;
        }

        return sprintf(
            'adPersonam %s Soll %s / Ist %s / Delta %s (%s)',
            $dimension,
            $row['soll'] ?? '-',
            $row['ist'] ?? '-',
            $row['delta'] ?? '-',
            $row['judgement'] ?? 'unvollstaendig',
        );
    }

    /**
     * @param  array<string, mixed>  $hogan
     */
    private function hoganScoreEvidence(array $hogan, string $section, string $scale): ?string
    {
        $score = $hogan[$section]['scores'][$scale] ?? null;

        if (! is_int($score) && ! is_float($score)) {
            return null;
        }

        return 'Hogan '.mb_strtoupper($section).' '.$scale.' '.$score;
    }

    /**
     * @param  array<string, mixed>  $hogan
     */
    private function hoganLowRiskLevel(array $hogan, string $scale): string
    {
        $score = $hogan['hpi']['scores'][$scale] ?? null;

        if (! is_int($score) && ! is_float($score)) {
            return 'Offen';
        }

        if ($score <= 25) {
            return 'Niedrig';
        }

        if ($score <= 45) {
            return 'Zu pruefen';
        }

        return 'Hoch';
    }

    /**
     * @param  array<string, mixed>  $bip
     * @param  list<string>  $bipSignals
     */
    private function bipExecutionFinding(array $bip, array $bipSignals): string
    {
        $action = $bip['scores']['Handlungsorientierung'] ?? null;
        $prudence = $bip['scores']['Gewissenhaftigkeit'] ?? null;

        if (is_float($action) || is_int($action) || is_float($prudence) || is_int($prudence)) {
            return sprintf(
                'BIP Handlungsorientierung %s, Gewissenhaftigkeit %s: Umsetzung, Tempo und Verbindlichkeit im Rollenfit bewerten.',
                $action ?? 'offen',
                $prudence ?? 'offen',
            );
        }

        return $this->containsAny($bipSignals, ['Handlungsorientierung', 'Gewissenhaftigkeit'])
            ? 'BIP-Signale stuetzen konsequente Umsetzung und Verbindlichkeit.'
            : 'Umsetzungskraft bleibt aus BIP-Signalen noch zu klaeren.';
    }

    /**
     * @param  array<string, mixed>  $bip
     * @param  list<string>  $bipSignals
     */
    private function bipExecutionLevel(array $bip, array $bipSignals): string
    {
        $action = $bip['scores']['Handlungsorientierung'] ?? null;
        $prudence = $bip['scores']['Gewissenhaftigkeit'] ?? null;

        if ((is_float($action) || is_int($action)) && $action >= 4.75) {
            return 'Hoch';
        }

        if ((is_float($prudence) || is_int($prudence)) && $prudence >= 4.75) {
            return 'Hoch';
        }

        return $this->containsAny($bipSignals, ['Handlungsorientierung', 'Gewissenhaftigkeit']) ? 'Hoch' : 'Mittel';
    }

    /**
     * @param  array<string, mixed>  $hogan
     */
    private function communicationFinding(array $hogan): string
    {
        $social = $hogan['hpi']['scores']['Soziale Umgänglichkeit'] ?? null;
        $recognition = $hogan['mvpi']['scores']['Anerkennung'] ?? null;

        if (is_int($social) && $social <= 35) {
            return "Hogan HPI Soziale Umgänglichkeit {$social}: Sichtbarkeit, Networking und Mobilisierungswirkung sind gezielt zu entwickeln.";
        }

        if (is_int($recognition) && $recognition >= 75) {
            return "MVPI Anerkennung {$recognition}: Sichtbarkeit und externe Wirkung koennen starke Motivatoren sein.";
        }

        return $this->containsAny($hogan['scale_signals'] ?? [], ['Soziale Umgaenglichkeit', 'Soziale Umgänglichkeit', 'Anerkennung'])
            ? 'Hogan-Signale weisen auf Sichtbarkeits-/Aussenwirkungsrelevanz hin.'
            : 'Sichtbarkeit und Mobilisierungswirkung gezielt explorieren.';
    }

    /**
     * @param  array<string, mixed>  $hogan
     */
    private function communicationLevel(array $hogan): string
    {
        $social = $hogan['hpi']['scores']['Soziale Umgänglichkeit'] ?? null;

        if (is_int($social) && $social <= 25) {
            return 'Niedrig';
        }

        if (is_int($social) && $social <= 45) {
            return 'Zu pruefen';
        }

        return 'Zu pruefen';
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return list<array<string, string>>
     */
    private function keyMetrics(array $profileData): array
    {
        $hbri = $profileData['hogan']['cognitive']['hbri_percentile'] ?? null;
        $rows = $profileData['adpersonam']['role_fit_rows'] ?? [];
        $dominantRow = collect($rows)
            ->sortByDesc(fn (array $row) => (int) ($row['ist'] ?? 0))
            ->first();

        return [
            [
                'label' => 'adPersonam Potenzialpassung',
                'value' => $this->adPersonamMetricValue($rows),
                'detail' => $this->adPersonamMetricDetail($rows),
            ],
            [
                'label' => 'HBRI',
                'value' => is_int($hbri) ? "{$hbri}. Pzt." : 'offen',
                'detail' => is_int($hbri) && $hbri >= 90 ? 'Critical Thinker / oberer Bereich' : 'Noch nicht belastbar extrahiert',
            ],
            [
                'label' => 'Dominanter Typus',
                'value' => $dominantRow ? (string) ($dominantRow['ist'] ?? 'offen').' %' : 'offen',
                'detail' => $dominantRow['dimension'] ?? 'adPersonam Typus noch offen',
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function adPersonamMetricValue(array $rows): string
    {
        if (! $rows) {
            return 'offen';
        }

        $average = collect($rows)->avg(fn (array $row) => is_numeric($row['ist'] ?? null) ? (int) $row['ist'] : null);

        return $average ? round($average).' %' : 'offen';
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function adPersonamMetricDetail(array $rows): string
    {
        if (! $rows) {
            return 'Soll/Ist-Profil noch offen';
        }

        $average = collect($rows)->avg(fn (array $row) => is_numeric($row['soll'] ?? null) ? (int) $row['soll'] : null);

        return $average ? 'Soll: '.round($average).' %' : 'Soll-Profil noch offen';
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return list<string>
     */
    private function intellectualFoundationBullets(array $profileData): array
    {
        $hbri = $profileData['hogan']['cognitive']['hbri_percentile'] ?? null;
        $bullets = [];

        $bullets[] = is_int($hbri) && $hbri >= 90
            ? "HBRI {$hbri}. Perzentil; komplexe Information wird schnell strukturiert."
            : 'Kognitive Leistungsindikatoren muessen im naechsten Review noch belastbar eingeordnet werden.';

        $bullets[] = 'Analytische Priorisierung und Entscheidungslogik werden mit Rollenanforderungen abgeglichen.';
        $bullets[] = 'Der finale Bericht trennt belegte Fakten, Interpretation und offene Validierungsfragen.';

        return $bullets;
    }

    /**
     * @param  array<string, mixed>  $profileData
     * @return list<string>
     */
    private function personalityStructureBullets(array $profileData): array
    {
        $rows = $profileData['adpersonam']['role_fit_rows'] ?? [];
        $bipSignals = $profileData['bip']['work_style_signals'] ?? [];
        $bullets = [];

        $bullets[] = $this->adPersonamFinding($rows, 'Belastbarkeit');
        $bullets[] = $this->containsAny($bipSignals, ['Handlungsorientierung', 'Gewissenhaftigkeit'])
            ? 'BIP-Signale stuetzen Verbindlichkeit, Disziplin und konsequente Umsetzung.'
            : 'Arbeitsstil, Verbindlichkeit und operative Exzellenz bleiben aus BIP-Sicht zu validieren.';
        $bullets[] = 'Motivationsstruktur und Rollenfit werden im Soll/Ist-Abgleich als Entwicklungshypothese dokumentiert.';

        return $bullets;
    }

    /**
     * @param  list<array<string, string>>  $competencies
     * @return list<string>
     */
    private function criticalDevelopmentBullets(array $competencies): array
    {
        $critical = collect($competencies)
            ->filter(fn (array $competency) => in_array($competency['level'], ['Mittel', 'Offen', 'Zu pruefen'], true))
            ->pluck('competence')
            ->values()
            ->all();

        if (! $critical) {
            return ['Keine kritische Luecke erkannt; Entwicklungsschwerpunkte dienen der Absicherung im Zielkontext.'];
        }

        return collect($critical)
            ->take(3)
            ->map(fn (string $competence) => "Entwicklungsfeld: {$competence} muss im Rollen- und Interviewkontext validiert werden.")
            ->values()
            ->all();
    }

    /**
     * @param  list<string>  $redFlags
     */
    private function headline(string $recommendation, array $redFlags): string
    {
        if ($recommendation === 'Ja') {
            return 'Fuehrungspotenzial vorhanden - mit klarer Entwicklungsperspektive';
        }

        if ($recommendation === 'Ja, aber') {
            return 'Fuehrungspotenzial vorhanden - mit gezielt zu pruefenden Entwicklungsfeldern';
        }

        if ($redFlags) {
            return 'Entscheidung nur mit gezielter Validierung der kritischen Punkte';
        }

        return 'Datenbasis noch unvollstaendig - Entscheidung zurueckstellen';
    }

    private function recommendationPhrase(string $recommendation): string
    {
        return match ($recommendation) {
            'Ja' => 'eine positive Empfehlung',
            'Ja, aber' => 'eine positive Empfehlung mit klaren Pruefpunkten',
            'Nein, ausser' => 'eine gesperrte Empfehlung bis zur Klaerung offener Punkte',
            default => 'keine positive Empfehlung',
        };
    }

    /**
     * @param  list<string>  $redFlags
     * @param  list<string>  $openQuestions
     * @param  list<string>  $developmentSupport
     * @param  array<string, list<string>>  $strengthsAndDevelopment
     * @return array<string, mixed>
     */
    private function feedbackGuides(string $recommendation, array $redFlags, array $openQuestions, array $developmentSupport, array $strengthsAndDevelopment): array
    {
        $clientFocus = $redFlags
            ? 'Die Auftraggeberin sollte die Red Flags priorisiert validieren und die Empfehlung erst nach Klaerung der offenen Fragen finalisieren.'
            : 'Die Auftraggeberin kann die Empfehlung als Entscheidungsgrundlage nutzen und die offenen Fragen im Gespraech gezielt absichern.';

        $assessedFocus = $developmentSupport
            ? 'Im Feedback an die assessierte Person stehen Staerken, konkrete Entwicklungsfelder und naechste Entwicklungsschritte im Vordergrund: '.implode(', ', array_slice($developmentSupport, 0, 3)).'.'
            : 'Im Feedback an die assessierte Person stehen Staerken, Rollenfit und Transfer in die konkrete Fuehrungspraxis im Vordergrund.';

        return [
            'client' => "Empfehlung: {$recommendation}. {$clientFocus} Zentrale Klaerungsfrage: ".($openQuestions[0] ?? 'Welche Evidenz stuetzt die finale Entscheidung?'),
            'assessed_person' => $assessedFocus,
            'client_talking_points' => array_values(array_filter([
                "Entscheidungslinie: {$recommendation}.",
                $redFlags ? 'Red Flags zuerst validieren: '.implode(' | ', array_slice($redFlags, 0, 3)) : 'Keine prioritaere Red Flag aus der strukturierten Datenlage erkannt.',
                $openQuestions ? 'Offene Fragen im Entscheidungsmeeting: '.implode(' | ', array_slice($openQuestions, 0, 3)) : null,
                'Staerken fuer die Zielrolle: '.implode(' | ', array_slice($strengthsAndDevelopment['strengths'] ?? [], 0, 3)),
            ])),
            'assessed_person_talking_points' => array_values(array_filter([
                'Zuerst Staerken spiegeln: '.implode(' | ', array_slice($strengthsAndDevelopment['strengths'] ?? [], 0, 3)),
                'Entwicklungsfelder konkretisieren: '.implode(' | ', array_slice($strengthsAndDevelopment['development_fields'] ?? [], 0, 3)),
                $developmentSupport ? 'Naechste Entwicklungsschritte: '.implode(' | ', array_slice($developmentSupport, 0, 3)) : null,
                'Feedback als Entwicklungshypothese formulieren und mit Beispielen aus der Fuehrungspraxis validieren.',
            ])),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function adPersonamFinding(array $rows, string $dimension): string
    {
        $row = collect($rows)->firstWhere('dimension', $dimension);

        if (! $row) {
            return "{$dimension} noch nicht belastbar extrahiert.";
        }

        return sprintf(
            '%s Soll %s, Ist %s, Delta %s: %s.',
            $dimension,
            $row['soll'] ?? '-',
            $row['ist'] ?? '-',
            $row['delta'] ?? '-',
            $row['judgement'] ?? 'unvollstaendig',
        );
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function adPersonamLevel(array $rows, string $dimension): string
    {
        $judgement = collect($rows)->firstWhere('dimension', $dimension)['judgement'] ?? null;

        return match ($judgement) {
            'uebertrifft', 'erfuellt' => 'Hoch',
            'knapp_unter' => 'Mittel',
            'kritische_luecke' => 'Niedrig',
            default => 'Offen',
        };
    }

    /**
     * @param  array<int, mixed>  $haystack
     * @param  list<string>  $needles
     */
    private function containsAny(array $haystack, array $needles): bool
    {
        $normalizedHaystack = collect($haystack)->map(fn ($item) => mb_strtolower((string) $item));

        return collect($needles)->contains(
            fn (string $needle) => $normalizedHaystack->contains(fn (string $item) => str_contains($item, mb_strtolower($needle))),
        );
    }
}
