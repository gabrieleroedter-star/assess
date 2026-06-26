<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CaseFile;

class AssessmentReportTemplate
{
    /**
     * @return array<string, string|null>
     */
    public function branding(string $branding): array
    {
        return match ($branding) {
            'roedter' => [
                'name' => 'Dr. Roedter Consulting',
                'short_name' => 'RC',
                'subtitle' => 'Executive Assessment & Leadership Advisory',
                'primary' => '#2d2a7a',
                'secondary' => '#5f6f89',
                'accent' => '#8a79d6',
                'logo_path' => $this->assetPath('roedter-icon.png'),
            ],
            'chefaerzte' => [
                'name' => 'Chefaerzte-Consulting',
                'short_name' => 'CC',
                'subtitle' => 'Executive Medical Leadership Advisory',
                'primary' => '#45606d',
                'secondary' => '#6e7f86',
                'accent' => '#7aa6b8',
                'logo_path' => null,
            ],
            'ypc' => [
                'name' => 'Your Personality Counts',
                'short_name' => 'YPC',
                'subtitle' => 'Private Leadership & Personality Development',
                'primary' => '#7a3f8f',
                'secondary' => '#7d6b85',
                'accent' => '#b26bc8',
                'logo_path' => null,
            ],
            default => [
                'name' => 'Schluchter, Licci & Partner',
                'short_name' => 'SLP',
                'subtitle' => 'Career Management Services',
                'primary' => '#163b6d',
                'secondary' => '#176f62',
                'accent' => '#10a8c7',
                'logo_path' => $this->assetPath('slup-icon.png'),
            ],
        };
    }

    /**
     * @return list<array{number: string, title: string}>
     */
    public function tableOfContents(): array
    {
        return [
            ['number' => '01', 'title' => 'Management Summary & Empfehlung'],
            ['number' => '02', 'title' => 'Datenbasis, Readiness und Instrumente'],
            ['number' => '03', 'title' => 'Führungskompetenzen und Soll/Ist-Passung'],
            ['number' => '04', 'title' => 'Risiken, Red Flags und offene Fragen'],
            ['number' => '05', 'title' => 'Feedback-Leitfäden'],
            ['number' => '06', 'title' => 'Annahmen, Grenzen und nächste Prüfschritte'],
        ];
    }

    public function reportTitle(CaseFile $caseFile): string
    {
        return match ($caseFile->report_type->value) {
            'development' => 'Executive Talent Development Report',
            'teamfit' => 'Executive Team Fit Assessment',
            default => 'Executive and Talent Assessment Intelligence',
        };
    }

    public function analysisType(CaseFile $caseFile): string
    {
        return match ($caseFile->report_type->value) {
            'development' => 'Entwicklung',
            'teamfit' => 'Teampassung',
            default => 'Selektion',
        };
    }

    /**
     * @return array<int, array{id: string, label: string, status: string, detail: string}>
     */
    public function instrumentStatus(array $dataBasis): array
    {
        $checks = collect($dataBasis['readiness_checklist'] ?? [])
            ->mapWithKeys(fn (array $check): array => [(string) ($check['id'] ?? '') => $check]);

        return collect($this->instrumentCatalog())
            ->map(function (array $instrument) use ($checks): array {
                $check = $checks->get($instrument['id']);

                return [
                    'id' => $instrument['id'],
                    'label' => $instrument['label'],
                    'status' => (string) ($check['status'] ?? 'optional'),
                    'detail' => (string) ($check['detail'] ?? $instrument['detail']),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: string, label: string, detail: string}>
     */
    public function instrumentCatalog(): array
    {
        return [
            ['id' => 'role_profile', 'label' => 'Soll-/Rollenprofil', 'detail' => 'Pflichtinput fuer Rollenpassung und finale Empfehlung.'],
            ['id' => 'adpersonam', 'label' => 'adPersonam Ist-/Soll-Profil', 'detail' => 'Pflichtinput fuer Potenzialpassung und Entwicklungsfelder.'],
            ['id' => 'hogan', 'label' => 'Hogan Reports', 'detail' => 'Pflichtinput fuer HPI/HDS/MVPI/HBRI-Signale.'],
            ['id' => 'bip', 'label' => 'BIP Profil', 'detail' => 'Pflichtinput fuer Arbeitsstil- und Kompetenzsignale.'],
            ['id' => 'linc', 'label' => 'LINC Profiler', 'detail' => 'Optional vorbereitet; wird spaeter als zusaetzliche Evidenzquelle integriert.'],
        ];
    }

    /**
     * @return array<string, string|null>
     */
    public function footerMeta(CaseFile $caseFile, array $brand): array
    {
        return [
            'confidentiality' => 'Vertraulich',
            'brand' => $brand['name'],
            'subject' => $caseFile->subject_key,
            'organization' => $caseFile->organization,
            'report_type' => $caseFile->report_type->value,
            'analysis_type' => $this->analysisType($caseFile),
        ];
    }

    public function footerLine(CaseFile $caseFile, array $brand): string
    {
        $meta = $this->footerMeta($caseFile, $brand);

        return implode(' | ', [
            $meta['confidentiality'],
            $meta['brand'],
            'Profil '.$meta['subject'],
            $meta['analysis_type'],
            $meta['organization'],
        ]);
    }

    private function assetPath(string $fileName): string
    {
        return getcwd().DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'report-assets'.DIRECTORY_SEPARATOR.$fileName;
    }
}
