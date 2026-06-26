<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\Assessment\AdPersonamProfileData;
use App\DTO\Assessment\AdPersonamSollProfileData;
use App\DTO\Assessment\BipProfileData;
use App\DTO\Assessment\HoganProfileData;
use App\DTO\Assessment\LeadershipCompetencyRequirementData;
use App\DTO\Assessment\RoleRequirementData;
use App\Models\AssessmentInput;
use Illuminate\Support\Str;

class AssessmentProfileNormalizer
{
    private const AD_PERSONAM_DIMENSIONS = [
        'Belastbarkeit',
        'Sozialmotivation',
        'Leistungsmotivation',
        'Machtmotivation',
        'Dynamiker - Ehrgeiziger',
        'Dynamiker - Innovativer',
        'Stabiler - Verantwortungsbewusster',
        'Stabiler - Empathischer',
    ];

    private const AD_PERSONAM_QUESTIONNAIRE_MAP = [
        'Belastbarkeit' => [
            'Extremsituationen aushalten',
            'Dauerhaften Stress aushalten',
            'Guter Umgang mit Stress',
            'Misserfolge verarbeiten',
            'Beruflichen und privaten Stress trennen',
            'Ausgeglichenheit',
        ],
        'Sozialmotivation' => [
            'Soziale Nähe aufbauen',
            'Soziale Naehe aufbauen',
            'Soziale Interaktion',
            'Wohltätigkeit',
            'Wohltaetigkeit',
            'Hilfsbereit',
            'Warmherzig',
        ],
        'Leistungsmotivation' => [
            'Ehrgeiz',
            'Wetteifer',
            'Ausdauer',
            'Zielorientiert',
            'Ergebnisorientiert',
            'Erfolgsorientiert',
        ],
        'Machtmotivation' => [
            'Besitz und Geld',
            'Einfluss und Kontrolle',
            'Durchsetzungsstark',
        ],
        'Dynamiker - Ehrgeiziger' => [
            'Ehrgeiz',
            'Wetteifer',
            'Erfolgsorientiert',
            'Spontan-flexibel',
            'Kontaktfreudig',
        ],
        'Dynamiker - Innovativer' => [
            'Offen für Neues',
            'Offen fuer Neues',
            'Kreativ',
            'Optimistisch',
            'zuversichtlich',
            'Spontan-flexibel',
        ],
        'Stabiler - Verantwortungsbewusster' => [
            'Diszipliniert',
            'Gründlich',
            'Gruendlich',
            'Analytisch',
            'Zuverlässig',
            'Zuverlaessig',
            'Strukturiert',
        ],
        'Stabiler - Empathischer' => [
            'Feinfühlig',
            'Feinfuehlig',
            'Diplomatisch',
            'Geduldig',
            'Hilfsbereit',
            'Warmherzig',
            'Respektvoll',
        ],
    ];

    private const BIP_KEYWORDS = [
        'Leistungsmotivation',
        'Gestaltungsmotivation',
        'Fuehrungsmotivation',
        'Führungsmotivation',
        'Gewissenhaftigkeit',
        'Flexibilitaet',
        'Flexibilität',
        'Handlungsorientierung',
        'Sensitivitaet',
        'Sensitivität',
        'Kontaktfaehigkeit',
        'Kontaktfähigkeit',
        'Teamorientierung',
        'Durchsetzungsstaerke',
        'Durchsetzungsstärke',
        'Emotionale Stabilitaet',
        'Emotionale Stabilität',
        'Belastbarkeit',
        'Selbstbewusstsein',
    ];

    private const BIP_DIMENSIONS = [
        'Leistungsmotivation',
        'Gestaltungsmotivation',
        'Führungsmotivation',
        'Fuehrungsmotivation',
        'Gewissenhaftigkeit',
        'Flexibilität',
        'Flexibilitaet',
        'Handlungsorientierung',
        'Sensitivität',
        'Sensitivitaet',
        'Kontaktfähigkeit',
        'Kontaktfaehigkeit',
        'Soziabilität',
        'Soziabilitaet',
        'Teamorientierung',
        'Durchsetzungsstärke',
        'Durchsetzungsstaerke',
        'Emotionale Stabilität',
        'Emotionale Stabilitaet',
        'Belastbarkeit',
        'Selbstbewusstsein',
    ];

    private const ROLE_REQUIREMENT_KEYWORDS = [
        'international',
        'steuerung',
        'stakeholder',
        'mobilisierung',
        'umsetzung',
        'fuehrung',
        'führung',
        'schnittstellen',
        'strategie',
        'transformation',
        'reiseintensitaet',
        'reiseintensität',
    ];

    private const HPI_SCALES = [
        'Ausgeglichenheit',
        'Ambition',
        'Soziale Umgänglichkeit',
        'Soziale Umgaenglichkeit',
        'Einfühlungsvermögen',
        'Einfuehlungsvermoegen',
        'Besonnenheit',
        'Wissbegierde',
        'Lernansatz',
    ];

    private const HDS_SCALES = [
        'Sprunghaft',
        'Skeptisch',
        'Vorsichtig',
        'Distanziert',
        'Passiver Widerstand',
        'Anmassend',
        'Anmaßend',
        'Draufgängerisch',
        'Draufgaengerisch',
        'Buntschillernd',
        'Phantasiereich',
        'Pedantisch',
        'Dienstbeflissen',
    ];

    private const MVPI_SCALES = [
        'Anerkennung',
        'Machtstreben',
        'Genussstreben',
        'Selbstlosigkeit',
        'Verbundenheit',
        'Tradition',
        'Sicherheitsstreben',
        'Profitstreben',
        'Ästhetik',
        'Aesthetik',
        'Wissenschaftsorientierung',
    ];

    /**
     * @return array<int, array{instrument: string, normalized_data: array<string, mixed>, confidence: float, notes: list<string>}>
     */
    public function normalize(AssessmentInput $input): array
    {
        return collect($input->detected_instruments ?? [])
            ->map(fn (string $instrument) => $this->normalizeInstrument($instrument, $input->text))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array{instrument: string, normalized_data: array<string, mixed>, confidence: float, notes: list<string>}|null
     */
    private function normalizeInstrument(string $instrument, string $text): ?array
    {
        return match ($instrument) {
            'hogan' => $this->normalizeHogan($text),
            'bip' => $this->normalizeBip($text),
            'adpersonam' => $this->normalizeAdPersonam($text),
            'role_profile' => $this->normalizeRoleProfile($text),
            default => null,
        };
    }

    /**
     * @return array{instrument: string, normalized_data: array<string, mixed>, confidence: float, notes: list<string>}
     */
    private function normalizeHogan(string $text): array
    {
        $hbriPercentile = null;

        if (preg_match('/HBRI[^0-9]{0,40}(\\d{1,3})\\s*(?:\\.|,)?\\s*(?:Perzentil|Pzt|Percentile)?/iu', $text, $matches)) {
            $hbriPercentile = min(100, max(0, (int) $matches[1]));
        }

        $scaleSignals = $this->keywordSignals($text, [
            'Soziale Umgaenglichkeit',
            'Soziale Umgänglichkeit',
            'Anerkennung',
            'Ambition',
            'Ausgeglichenheit',
            'Besonnenheit',
            'Wissbegierde',
            'HDS',
            'MVPI',
        ]);
        $hpi = $this->extractScaleScores($text, self::HPI_SCALES);
        $hds = $this->extractScaleScores($text, self::HDS_SCALES);
        $mvpi = $this->extractScaleScores($text, self::MVPI_SCALES);
        $flashDetected = Str::contains(Str::lower($text), 'flash');
        $dto = new HoganProfileData(
            reports: [
                'flash' => $flashDetected,
                'hpi' => $hpi !== [],
                'hds' => $hds !== [],
                'mvpi' => $mvpi !== [],
                'hbri' => $hbriPercentile !== null,
            ],
            cognitive: [
                'hbri_percentile' => $hbriPercentile,
                'interpretation_hint' => $hbriPercentile !== null && $hbriPercentile >= 90 ? 'critical_thinker' : null,
            ],
            hpi: [
                'scores' => $hpi,
                'low' => $this->scoreBand($hpi, max: 25),
                'high' => $this->scoreBand($hpi, min: 75),
            ],
            hds: [
                'scores' => $hds,
                'moderate_risks' => $this->scoreBand($hds, min: 70, max: 89),
                'high_risks' => $this->scoreBand($hds, min: 90),
            ],
            mvpi: [
                'scores' => $mvpi,
                'low_values' => $this->scoreBand($mvpi, max: 25),
                'drivers' => $this->scoreBand($mvpi, min: 75),
            ],
            interpretationSignals: $this->hoganInterpretationSignals($hpi, $hds, $mvpi, $hbriPercentile),
            scaleSignals: $scaleSignals,
        );

        return [
            'instrument' => 'hogan',
            'normalized_data' => $this->withSchema($dto->toArray(), 'hogan_profile_v1'),
            'confidence' => $hbriPercentile !== null || $hpi || $hds || $mvpi ? 0.82 : 0.45,
            'notes' => ['Prototype extraction from anonymized Hogan text, including FLASH/HPI/HDS/MVPI when available.'],
        ];
    }

    /**
     * @return array{instrument: string, normalized_data: array<string, mixed>, confidence: float, notes: list<string>}
     */
    private function normalizeBip(string $text): array
    {
        $signals = $this->keywordSignals($text, self::BIP_KEYWORDS);
        $scores = $this->extractBipScores($text);
        $dto = new BipProfileData(
            scores: $scores,
            workStyleSignals: $signals,
            highScores: $this->decimalScoreBand($scores, min: 4.75),
            lowScores: $this->decimalScoreBand($scores, max: 3.25),
            interpretationSignals: $this->bipInterpretationSignals($scores, $signals),
        );

        return [
            'instrument' => 'bip',
            'normalized_data' => $this->withSchema($dto->toArray(), 'bip_profile_v1'),
            'confidence' => $scores ? 0.82 : ($signals ? 0.65 : 0.35),
            'notes' => ['Prototype extraction from anonymized BIP text, including profile mean scores when available.'],
        ];
    }

    /**
     * @return array{instrument: string, normalized_data: array<string, mixed>, confidence: float, notes: list<string>}
     */
    private function normalizeAdPersonam(string $text): array
    {
        $sollSection = $this->sectionAfter($text, 'adPersonam Soll-Profil:', 'adPersonam Ist-Profil:');
        $istSection = $this->sectionAfter($text, 'adPersonam Ist-Profil:', null);
        $questionnaireScores = $this->extractAdPersonamQuestionnaireScores($sollSection);
        $derivedSoll = $this->deriveAdPersonamSollFromQuestionnaire($questionnaireScores);
        $rows = [];

        foreach (self::AD_PERSONAM_DIMENSIONS as $dimension) {
            $soll = $this->extractPercent($sollSection, $dimension) ?? $derivedSoll[$dimension] ?? null;
            $ist = $this->extractPercent($istSection, $dimension);

            if ($soll !== null || $ist !== null) {
                $delta = $soll !== null && $ist !== null ? $ist - $soll : null;
                $rows[] = [
                    'dimension' => $dimension,
                    'soll' => $soll,
                    'ist' => $ist,
                    'delta' => $delta,
                    'judgement' => $delta !== null ? $this->judgement($delta) : 'unvollstaendig',
                ];
            }
        }
        $sollDto = new AdPersonamSollProfileData($questionnaireScores, $derivedSoll);
        $dto = new AdPersonamProfileData(
            roleFitRows: $rows,
            averageDelta: $this->averageDelta($rows),
            questionnaireScores: $questionnaireScores,
            derivedSollProfile: $derivedSoll,
            interpretationSignals: $this->adPersonamInterpretationSignals($rows),
        );

        return [
            'instrument' => 'adpersonam',
            'normalized_data' => $this->withSchema([
                ...$dto->toArray(),
                'soll_profile' => $sollDto->toArray(),
            ], 'adpersonam_profile_v1'),
            'confidence' => $rows ? 0.84 : ($questionnaireScores ? 0.62 : 0.40),
            'notes' => ['Prototype extraction from adPersonam Soll/Ist text and role-questionnaire items.'],
        ];
    }

    /**
     * @return array{instrument: string, normalized_data: array<string, mixed>, confidence: float, notes: list<string>}
     */
    private function normalizeRoleProfile(string $text): array
    {
        $requirements = $this->keywordSignals($text, self::ROLE_REQUIREMENT_KEYWORDS);
        $roleDto = new RoleRequirementData($requirements, mb_strlen($text));
        $competencyDto = new LeadershipCompetencyRequirementData(
            roleSignals: $requirements,
            competencies: $this->leadershipCompetenciesForRoleSignals($requirements),
        );

        return [
            'instrument' => 'role_profile',
            'normalized_data' => $this->withSchema([
                ...$roleDto->toArray(),
                'leadership_competency_requirements' => $competencyDto->toArray(),
            ], 'role_profile_v1'),
            'confidence' => $requirements ? 0.60 : 0.35,
            'notes' => ['Prototype keyword extraction from role profile text.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withSchema(array $data, string $schema): array
    {
        return [
            'schema' => $schema,
            ...$data,
        ];
    }

    /**
     * @param  list<string>  $requirements
     * @return list<string>
     */
    private function leadershipCompetenciesForRoleSignals(array $requirements): array
    {
        $competencies = ['Belastbarkeit', 'Umsetzungskraft'];

        if ($this->containsSignal($requirements, ['strategie', 'international', 'steuerung'])) {
            $competencies[] = 'Analytik & Strategie';
        }

        if ($this->containsSignal($requirements, ['fuehrung', 'führung', 'schnittstellen'])) {
            $competencies[] = 'Mitarbeiterfuehrung';
        }

        if ($this->containsSignal($requirements, ['stakeholder', 'mobilisierung', 'transformation'])) {
            $competencies[] = 'Inspirationskraft';
            $competencies[] = 'Kommunikation & Sichtbarkeit';
        }

        if ($this->containsSignal($requirements, ['stakeholder', 'schnittstellen', 'transformation'])) {
            $competencies[] = 'Durchsetzungsstaerke';
        }

        return array_values(array_unique($competencies));
    }

    /**
     * @param  list<string>  $haystack
     * @param  list<string>  $needles
     */
    private function containsSignal(array $haystack, array $needles): bool
    {
        $normalizedHaystack = collect($haystack)->map(fn (string $signal) => Str::lower($signal));

        return collect($needles)->contains(
            fn (string $needle) => $normalizedHaystack->contains(fn (string $signal) => Str::contains($signal, Str::lower($needle))),
        );
    }

    /**
     * @param  array<int, string>  $keywords
     * @return list<string>
     */
    private function keywordSignals(string $text, array $keywords): array
    {
        return collect($keywords)
            ->filter(fn (string $keyword) => Str::contains(Str::lower($text), Str::lower($keyword)))
            ->map(fn (string $keyword) => str_replace(['Fuehrung', 'fuehrung'], ['Führung', 'Führung'], $keyword))
            ->unique()
            ->values()
            ->all();
    }

    private function sectionAfter(string $text, string $start, ?string $end): string
    {
        $startPosition = mb_stripos($text, $start);

        if ($startPosition === false) {
            return $text;
        }

        $section = mb_substr($text, $startPosition + mb_strlen($start));

        if ($end === null) {
            return $section;
        }

        $endPosition = mb_stripos($section, $end);

        return $endPosition === false ? $section : mb_substr($section, 0, $endPosition);
    }

    private function extractPercent(string $text, string $dimension): ?int
    {
        $pattern = '/'.preg_quote($dimension, '/').'[^0-9]{0,40}(\\d{1,3})\\s*%?/iu';

        if (! preg_match($pattern, $text, $matches)) {
            return null;
        }

        return min(100, max(0, (int) $matches[1]));
    }

    /**
     * @return array<string, int>
     */
    private function extractAdPersonamQuestionnaireScores(string $text): array
    {
        $scores = [];
        $items = collect(self::AD_PERSONAM_QUESTIONNAIRE_MAP)
            ->flatten()
            ->unique()
            ->values()
            ->all();

        foreach ($items as $item) {
            $canonical = $this->canonicalAdPersonamItem((string) $item);

            if (isset($scores[$canonical])) {
                continue;
            }

            $pattern = '/'.preg_quote((string) $item, '/').'[^0-9]{0,80}([1-5])(?:\\b|\\s)/iu';

            if (preg_match($pattern, $text, $matches)) {
                $scores[$canonical] = (int) $matches[1];
            }
        }

        return $scores;
    }

    /**
     * @param  array<string, int>  $questionnaireScores
     * @return array<string, int>
     */
    private function deriveAdPersonamSollFromQuestionnaire(array $questionnaireScores): array
    {
        $profile = [];

        foreach (self::AD_PERSONAM_QUESTIONNAIRE_MAP as $dimension => $items) {
            $values = collect($items)
                ->map(fn (string $item) => $questionnaireScores[$this->canonicalAdPersonamItem($item)] ?? null)
                ->filter(fn ($value) => is_int($value));

            if ($values->isNotEmpty()) {
                $profile[$dimension] = (int) round((($values->average() - 1) / 4) * 100);
            }
        }

        return $profile;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return list<string>
     */
    private function adPersonamInterpretationSignals(array $rows): array
    {
        return collect($rows)
            ->filter(fn (array $row) => isset($row['judgement']) && $row['judgement'] !== 'unvollstaendig')
            ->map(function (array $row) {
                return match ($row['judgement']) {
                    'uebertrifft' => "adPersonam {$row['dimension']}: ueber Soll; als Rollenstaerke nutzbar.",
                    'erfuellt' => "adPersonam {$row['dimension']}: Soll weitgehend erfuellt.",
                    'knapp_unter' => "adPersonam {$row['dimension']}: knapp unter Soll; Entwicklung/Validierung empfohlen.",
                    default => "adPersonam {$row['dimension']}: kritische Soll/Ist-Luecke; vor Entscheidung klaeren.",
                };
            })
            ->values()
            ->all();
    }

    /**
     * @param  list<string>  $scales
     * @return array<string, int>
     */
    private function extractScaleScores(string $text, array $scales): array
    {
        $scores = [];

        foreach ($scales as $scale) {
            $canonical = $this->canonicalScaleName($scale);

            if (isset($scores[$canonical])) {
                continue;
            }

            $pattern = '/'.preg_quote($scale, '/').'\\s+(\\d{1,3})(?!\\d)/iu';

            if (preg_match($pattern, $text, $matches)) {
                $scores[$canonical] = min(100, max(0, (int) $matches[1]));
            }
        }

        return $scores;
    }

    /**
     * @return array<string, float>
     */
    private function extractBipScores(string $text): array
    {
        $scores = [];

        foreach (self::BIP_DIMENSIONS as $dimension) {
            $canonical = $this->canonicalBipName($dimension);

            if (isset($scores[$canonical])) {
                continue;
            }

            $pattern = '/'.preg_quote($dimension, '/').'\\s+(\\d{1,2}[\\.,]\\d{1,2})(?!\\d)/iu';

            if (preg_match($pattern, $text, $matches)) {
                $scores[$canonical] = round((float) str_replace(',', '.', $matches[1]), 2);
            }
        }

        return $scores;
    }

    /**
     * @param  array<string, float>  $scores
     * @return array<string, float>
     */
    private function decimalScoreBand(array $scores, ?float $min = null, ?float $max = null): array
    {
        return collect($scores)
            ->filter(fn (float $score) => ($min === null || $score >= $min) && ($max === null || $score <= $max))
            ->all();
    }

    /**
     * @param  array<string, float>  $scores
     * @param  list<string>  $signals
     * @return list<string>
     */
    private function bipInterpretationSignals(array $scores, array $signals): array
    {
        $interpretation = [];

        foreach ($this->decimalScoreBand($scores, min: 4.75) as $dimension => $score) {
            $interpretation[] = "BIP {$dimension} {$score}: ausgepraegte Selbstbeschreibung.";
        }

        foreach ($this->decimalScoreBand($scores, max: 3.25) as $dimension => $score) {
            $interpretation[] = "BIP {$dimension} {$score}: niedrige Auspraegung gezielt im Rollenfit pruefen.";
        }

        if (! $interpretation && $signals) {
            $interpretation[] = 'BIP-Dimensionen erkannt; konkrete Auspraegungen muessen aus Profilwerten validiert werden.';
        }

        return array_values(array_unique($interpretation));
    }

    /**
     * @param  array<string, int>  $scores
     * @return array<string, int>
     */
    private function scoreBand(array $scores, ?int $min = null, ?int $max = null): array
    {
        return collect($scores)
            ->filter(fn (int $score) => ($min === null || $score >= $min) && ($max === null || $score <= $max))
            ->all();
    }

    /**
     * @param  array<string, int>  $hpi
     * @param  array<string, int>  $hds
     * @param  array<string, int>  $mvpi
     * @return list<string>
     */
    private function hoganInterpretationSignals(array $hpi, array $hds, array $mvpi, ?int $hbriPercentile): array
    {
        $signals = [];

        if ($hbriPercentile !== null && $hbriPercentile >= 90) {
            $signals[] = 'Sehr starkes analytisches Fundament / Critical-Thinking-Indikator.';
        }

        if (($hpi['Soziale Umgänglichkeit'] ?? 100) <= 35) {
            $signals[] = 'Zurueckhaltende soziale Sichtbarkeit; Mobilisierungswirkung aktiv entwickeln.';
        }

        if (($hpi['Einfühlungsvermögen'] ?? 100) <= 25) {
            $signals[] = 'Niedrige Beziehungs-/Empathiesignale aus HPI; Wirkung auf Mitarbeiterfuehrung pruefen.';
        }

        if (($hpi['Ambition'] ?? 100) <= 30) {
            $signals[] = 'Ambition niedrig bis moderat; Eigenvermarktung und Fuehrungsanspruch explorieren.';
        }

        foreach ($this->scoreBand($hds, min: 70) as $scale => $score) {
            $signals[] = "HDS-Risiko {$scale} ({$score}); Verhalten unter Druck gezielt validieren.";
        }

        foreach ($this->scoreBand($mvpi, min: 75) as $scale => $score) {
            $signals[] = "Starker Wert-/Motivtreiber {$scale} ({$score}); Kultur- und Rollenfit beachten.";
        }

        return array_values(array_unique($signals));
    }

    private function canonicalScaleName(string $scale): string
    {
        return match ($scale) {
            'Soziale Umgaenglichkeit' => 'Soziale Umgänglichkeit',
            'Einfuehlungsvermoegen' => 'Einfühlungsvermögen',
            'Draufgaengerisch' => 'Draufgängerisch',
            'Aesthetik' => 'Ästhetik',
            'Anmaßend' => 'Anmassend',
            default => $scale,
        };
    }

    private function canonicalBipName(string $dimension): string
    {
        return match ($dimension) {
            'Fuehrungsmotivation' => 'Führungsmotivation',
            'Flexibilitaet' => 'Flexibilität',
            'Sensitivitaet' => 'Sensitivität',
            'Kontaktfaehigkeit' => 'Kontaktfähigkeit',
            'Soziabilitaet' => 'Soziabilität',
            'Durchsetzungsstaerke' => 'Durchsetzungsstärke',
            'Emotionale Stabilitaet' => 'Emotionale Stabilität',
            default => $dimension,
        };
    }

    private function canonicalAdPersonamItem(string $item): string
    {
        return match ($item) {
            'Soziale Naehe aufbauen' => 'Soziale Nähe aufbauen',
            'Wohltaetigkeit' => 'Wohltätigkeit',
            'Offen fuer Neues' => 'Offen für Neues',
            'Gruendlich' => 'Gründlich',
            'Zuverlaessig' => 'Zuverlässig',
            'Feinfuehlig' => 'Feinfühlig',
            default => $item,
        };
    }

    private function judgement(int $delta): string
    {
        if ($delta >= 6) {
            return 'uebertrifft';
        }

        if ($delta >= -5) {
            return 'erfuellt';
        }

        if ($delta >= -10) {
            return 'knapp_unter';
        }

        return 'kritische_luecke';
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function averageDelta(array $rows): ?float
    {
        $deltas = collect($rows)
            ->pluck('delta')
            ->filter(fn ($delta) => is_int($delta) || is_float($delta));

        return $deltas->isEmpty() ? null : round($deltas->average(), 2);
    }
}
