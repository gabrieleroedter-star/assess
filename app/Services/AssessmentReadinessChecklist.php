<?php

declare(strict_types=1);

namespace App\Services;

class AssessmentReadinessChecklist
{
    /**
     * @return list<array{id: string, label: string, status: string, detail: string}>
     */
    public function build(array $detected, array $missing): array
    {
        return collect($this->instruments())
            ->map(fn (array $instrument): array => [
                'id' => $instrument['id'],
                'label' => $instrument['label'],
                'status' => $this->statusFor($instrument, $detected, $missing),
                'detail' => in_array($instrument['id'], $detected, true)
                    ? 'Vorhanden und fuer die Draft-Erstellung erkannt.'
                    : $instrument['missing_detail'],
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array{id: string, optional?: bool}  $instrument
     * @param  list<string>  $detected
     * @param  list<string>  $missing
     */
    private function statusFor(array $instrument, array $detected, array $missing): string
    {
        if (in_array($instrument['id'], $detected, true)) {
            return 'fulfilled';
        }

        if ($instrument['optional'] ?? false) {
            return 'optional';
        }

        return in_array($instrument['id'], $missing, true) ? 'missing' : 'fulfilled';
    }

    /**
     * @return list<array{id: string, label: string, missing_detail: string, optional?: bool}>
     */
    private function instruments(): array
    {
        return [
            [
                'id' => 'role_profile',
                'label' => 'Soll-/Rollenprofil',
                'missing_detail' => 'Rollenanforderung fehlt; finale Passung und Empfehlung bleiben gesperrt.',
            ],
            [
                'id' => 'adpersonam',
                'label' => 'adPersonam Ist-/Soll-Profil',
                'missing_detail' => 'Soll-/Ist-Abgleich fehlt; Potenzialpassung und Entwicklungsfelder bleiben offen.',
            ],
            [
                'id' => 'hogan',
                'label' => 'Hogan Reports',
                'missing_detail' => 'Hogan-Signale fehlen; HPI/HDS/MVPI/HBRI-Interpretation bleibt offen.',
            ],
            [
                'id' => 'bip',
                'label' => 'BIP Profil',
                'missing_detail' => 'BIP-Arbeitsstil- und Kompetenzsignale fehlen.',
            ],
            [
                'id' => 'linc',
                'label' => 'LINC Profiler',
                'missing_detail' => 'Optional vorbereitet; LINC wird spaeter als zusaetzliche Evidenzquelle integriert.',
                'optional' => true,
            ],
        ];
    }
}
