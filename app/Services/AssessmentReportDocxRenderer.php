<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use ZipArchive;

class AssessmentReportDocxRenderer
{
    public function __construct(
        private readonly AssessmentReportTemplate $template,
    ) {}

    public function render(CaseFile $caseFile, ReportDraft $draft): string
    {
        $overview = $this->sectionContent($draft, '01');
        $dataBasis = $this->sectionContent($draft, '02');
        $intelligence = $this->sectionContent($draft, '03');
        $brand = $this->template->branding((string) $caseFile->branding);
        $documentXml = $this->documentXml($caseFile, $draft, $overview, $dataBasis, $intelligence, $brand);

        return $this->zipDocx($documentXml, $this->footerXml($caseFile, $brand), $this->stylesXml(), $this->numberingXml());
    }

    public function fileName(CaseFile $caseFile): string
    {
        $subject = Str::of($caseFile->subject_key)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '-')->trim('-')->lower();
        $role = Str::of($caseFile->role)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '-')->trim('-')->lower();

        return "assessment-report-{$subject}-{$role}.docx";
    }

    /**
     * @param  array<string, mixed>  $overview
     * @param  array<string, mixed>  $dataBasis
     * @param  array<string, mixed>  $intelligence
     * @param  array<string, string>  $brand
     */
    private function documentXml(CaseFile $caseFile, ReportDraft $draft, array $overview, array $dataBasis, array $intelligence, array $brand): string
    {
        $body = [];
        $body[] = $this->paragraph($brand['name'], 'Eyebrow');
        $body[] = $this->paragraph((string) ($brand['subtitle'] ?? ''), 'Meta');
        $body[] = $this->paragraph($this->template->reportTitle($caseFile), 'Title');
        $body[] = $this->paragraph('Profil: '.$caseFile->subject_key, 'Meta');
        $body[] = $this->paragraph('Rolle: '.$caseFile->role, 'Meta');
        $body[] = $this->paragraph('Organisation: '.$caseFile->organization, 'Meta');
        $body[] = $this->paragraph('Reporttyp: '.$caseFile->report_type->value, 'Meta');
        $body[] = $this->paragraph('Vertraulich', 'Meta');
        $body[] = $this->pageBreak();

        $body[] = $this->paragraph('Inhaltsverzeichnis', 'Heading1');
        foreach ($this->template->tableOfContents() as $entry) {
            $body[] = $this->paragraph($entry['number'].'  '.$entry['title'], 'Normal');
        }
        $body[] = $this->pageBreak();

        $body[] = $this->paragraph('01 Management Summary & Empfehlung', 'Heading1');
        $body[] = $this->callout($overview['headline'] ?? 'Management Summary', $overview['summary'] ?? 'Die Management Summary wird aus den hochgeladenen Profilen vorbereitet.', $brand['primary']);
        $body[] = $this->metricsTable($overview['key_metrics'] ?? [], $brand);
        $body[] = $this->synthesisTable($overview['synthesis_blocks'] ?? [], $brand);

        $body[] = $this->paragraph('02 Datenbasis, Readiness und Instrumente', 'Heading1');
        $body[] = $this->readinessTable($dataBasis, $brand);
        $body[] = $this->dataBasisTable($dataBasis, $brand);

        $body[] = $this->paragraph('03 Führungskompetenzen und Soll/Ist-Passung', 'Heading1');
        $body[] = $this->paragraph('Befund Hogan HPI/HDS/MVPI/HBRI/FLASH', 'Heading2');
        $body[] = $this->paragraph($intelligence['hogan_interpretation']['summary'] ?? 'Hogan-Befund wird nach Review befuellt.', 'Normal');
        $body[] = $this->hoganTable($intelligence['hogan_interpretation'] ?? [], $brand);
        $body[] = $this->paragraph('Befund BIP', 'Heading2');
        $body[] = $this->paragraph($intelligence['bip_interpretation']['summary'] ?? 'BIP-Befund wird nach Review befuellt.', 'Normal');
        $body[] = $this->bipTable($intelligence['bip_interpretation'] ?? [], $brand);
        $body[] = $this->paragraph('Befund adPersonam Soll/Ist', 'Heading2');
        $body[] = $this->paragraph($intelligence['adpersonam_interpretation']['summary'] ?? 'adPersonam-Befund wird nach Review befuellt.', 'Normal');
        $body[] = $this->adPersonamTable($intelligence['adpersonam_interpretation']['rows'] ?? [], $brand);
        $body[] = $this->competencyTable($intelligence['competencies'] ?? [], $brand);
        $body[] = $this->paragraph('Stärken und Entwicklungsfelder', 'Heading2');
        $body[] = $this->strengthsDevelopmentTable($intelligence['strengths_and_development_fields'] ?? [], $brand);

        $body[] = $this->paragraph('04 Risiken, Red Flags und offene Fragen', 'Heading1');
        $body[] = $this->paragraph('Vorlaeufige Empfehlung: '.($intelligence['recommendation'] ?? 'offen'), 'Strong');
        $body[] = $this->paragraph('Red Flags', 'Heading2');
        $body[] = $this->bulletList($intelligence['red_flags'] ?? ['Keine prioritaere Red Flag aus den strukturierten Inputs erkannt.']);
        $body[] = $this->paragraph('Konsistenzpruefung', 'Heading2');
        $body[] = $this->bulletList($intelligence['consistency_checks'] ?? ['Keine prioritaeren Widersprueche zwischen den strukturierten Profilen erkannt.']);
        $body[] = $this->paragraph('Offene Fragen', 'Heading2');
        $body[] = $this->bulletList($intelligence['open_questions'] ?? []);
        $body[] = $this->paragraph('Entwicklungsunterstuetzung', 'Heading2');
        $body[] = $this->bulletList($intelligence['development_support'] ?? []);

        $body[] = $this->paragraph('05 Feedback-Leitfäden', 'Heading1');
        $body[] = $this->paragraph('Auftraggeber', 'Heading2');
        $body[] = $this->paragraph($intelligence['feedback_guides']['client'] ?? 'Leitfaden wird nach Review befuellt.', 'Normal');
        $body[] = $this->bulletList($intelligence['feedback_guides']['client_talking_points'] ?? []);
        $body[] = $this->paragraph('Assessierte Person', 'Heading2');
        $body[] = $this->paragraph($intelligence['feedback_guides']['assessed_person'] ?? 'Feedbackleitfaden wird nach Review befuellt.', 'Normal');
        $body[] = $this->bulletList($intelligence['feedback_guides']['assessed_person_talking_points'] ?? []);

        $body[] = $this->paragraph('06 Annahmen, Grenzen und nächste Prüfschritte', 'Heading1');
        $body[] = $this->paragraph('Annahmen', 'Heading2');
        $body[] = $this->bulletList($draft->assumptions ?? []);
        $body[] = $this->paragraph('Warnings', 'Heading2');
        $body[] = $this->bulletList($draft->warnings ?? []);
        $body[] = $this->sectionProperties();

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<w:body>'.implode('', $body).'</w:body></w:document>';
    }

    /**
     * @param  array<int, mixed>  $items
     */
    private function bulletList(array $items): string
    {
        if ($items === []) {
            return $this->paragraph('Noch offen.', 'Normal');
        }

        return collect($items)
            ->map(fn ($item) => '<w:p><w:pPr><w:pStyle w:val="Normal"/><w:numPr><w:ilvl w:val="0"/><w:numId w:val="1"/></w:numPr></w:pPr><w:r><w:t>'.$this->e((string) $item).'</w:t></w:r></w:p>')
            ->implode('');
    }

    /**
     * @param  list<array<string, mixed>>  $metrics
     * @param  array<string, string>  $brand
     */
    private function metricsTable(array $metrics, array $brand): string
    {
        $cells = collect($metrics)->take(3)->map(fn (array $metric) => implode("\n", [
            (string) ($metric['value'] ?? 'offen'),
            (string) ($metric['label'] ?? 'Kennzahl'),
            (string) ($metric['detail'] ?? ''),
        ]))->all();

        return $this->table([$cells], [3000, 3000, 3000], $brand, true);
    }

    /**
     * @param  list<array<string, mixed>>  $blocks
     * @param  array<string, string>  $brand
     */
    private function synthesisTable(array $blocks, array $brand): string
    {
        $rows = collect($blocks)->chunk(2)->map(function ($chunk) {
            return $chunk->map(fn (array $block) => (string) ($block['title'] ?? 'Synthese')."\n".implode("\n", $block['bullets'] ?? []))->values()->all();
        })->values()->all();

        return $this->table($rows, [4500, 4500], $brand);
    }

    /**
     * @param  array<string, mixed>  $dataBasis
     * @param  array<string, string>  $brand
     */
    private function dataBasisTable(array $dataBasis, array $brand): string
    {
        $rows = [['Instrument', 'Status', 'Bedeutung']];
        foreach ($this->template->instrumentStatus($dataBasis) as $instrument) {
            $rows[] = [
                $instrument['label'],
                $this->statusLabel($instrument['status']),
                $instrument['detail'],
            ];
        }

        return $this->table($rows, [2400, 1600, 5000], $brand, false, true);
    }

    /**
     * @param  array<string, mixed>  $dataBasis
     * @param  array<string, string>  $brand
     */
    private function readinessTable(array $dataBasis, array $brand): string
    {
        $rows = [['Pruefpunkt', 'Status', 'Bedeutung']];

        foreach (($dataBasis['readiness_checklist'] ?? []) as $check) {
            $rows[] = [
                (string) ($check['label'] ?? $check['id'] ?? 'Pruefpunkt'),
                ($check['status'] ?? '') === 'fulfilled' ? 'erfuellt' : 'offen',
                (string) ($check['detail'] ?? ''),
            ];
        }

        return $this->table($rows, [2600, 1400, 5000], $brand, false, true);
    }

    /**
     * @param  list<array<string, string>>  $competencies
     * @param  array<string, string>  $brand
     */
    private function competencyTable(array $competencies, array $brand): string
    {
        $rows = [['Kompetenz', 'Anforderung', 'Befund', 'Niveau', 'Evidenzlage']];
        foreach ($competencies as $competency) {
            $rows[] = [
                $competency['competence'] ?? '',
                $competency['requirement'] ?? '',
                $competency['finding'] ?? '',
                $competency['level'] ?? '',
                (isset($competency['evidence_sources']) ? implode(', ', $competency['evidence_sources']) : 'offen').' / '.($competency['confidence'] ?? 'offen'),
            ];
        }

        return $this->table($rows, [1900, 1400, 3400, 1100, 1200], $brand, false, true);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, string>  $brand
     */
    private function strengthsDevelopmentTable(array $fields, array $brand): string
    {
        return $this->table([
            ['Priorisierte Staerken', 'Entwicklungsfelder'],
            [
                implode("\n", $fields['strengths'] ?? []),
                implode("\n", $fields['development_fields'] ?? []),
            ],
        ], [4500, 4500], $brand, false, true);
    }

    /**
     * @param  array<string, mixed>  $hogan
     * @param  array<string, string>  $brand
     */
    private function hoganTable(array $hogan, array $brand): string
    {
        $rows = [
            ['Bereich', 'Signale'],
            [
                'HPI',
                'Niedrig: '.$this->keysLabel($hogan['hpi_extremes']['low'] ?? [])."\n"
                .'Hoch: '.$this->keysLabel($hogan['hpi_extremes']['high'] ?? []),
            ],
            [
                'HDS',
                'Moderat: '.$this->keysLabel($hogan['hds_risks']['moderate'] ?? [])."\n"
                .'Hoch: '.$this->keysLabel($hogan['hds_risks']['high'] ?? []),
            ],
            ['MVPI', $this->keysLabel($hogan['mvpi_drivers'] ?? [])],
        ];

        return $this->table($rows, [2300, 6700], $brand, false, true);
    }

    /**
     * @param  array<string, mixed>  $bip
     * @param  array<string, string>  $brand
     */
    private function bipTable(array $bip, array $brand): string
    {
        $rows = [
            ['Bereich', 'Signale'],
            ['Hohe BIP-Werte', $this->keysLabel($bip['high_scores'] ?? [])],
            ['Niedrige BIP-Werte', $this->keysLabel($bip['low_scores'] ?? [])],
        ];

        return $this->table($rows, [2300, 6700], $brand, false, true);
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  array<string, string>  $brand
     */
    private function adPersonamTable(array $rows, array $brand): string
    {
        $tableRows = [['Dimension', 'Soll', 'Ist', 'Delta', 'Beurteilung']];

        foreach ($rows as $row) {
            $tableRows[] = [
                (string) ($row['dimension'] ?? ''),
                (string) ($row['soll'] ?? '-'),
                (string) ($row['ist'] ?? '-'),
                (string) ($row['delta'] ?? '-'),
                (string) ($row['judgement'] ?? ''),
            ];
        }

        return $this->table($tableRows, [2400, 1200, 1200, 1200, 3000], $brand, false, true);
    }

    /**
     * @param  array<string, mixed>  $items
     */
    private function keysLabel(array $items): string
    {
        return $items === [] ? 'keine erkannt' : implode(', ', array_keys($items));
    }

    /**
     * @param  list<array<int, string>|string>  $rows
     * @param  list<int>  $widths
     * @param  array<string, string>  $brand
     */
    private function table(array $rows, array $widths, array $brand, bool $metric = false, bool $firstHeader = false): string
    {
        $xmlRows = [];
        foreach ($rows as $rowIndex => $row) {
            $cells = is_array($row) ? $row : [$row];
            $xmlCells = [];
            foreach ($cells as $cellIndex => $cell) {
                $width = $widths[$cellIndex] ?? 3000;
                $fill = ($firstHeader && $rowIndex === 0) ? $this->hex($brand['primary']) : ($metric ? 'E8F1FF' : 'FFFFFF');
                $style = ($firstHeader && $rowIndex === 0) ? 'TableHeader' : ($metric ? 'Metric' : 'Normal');
                $paragraphs = collect(explode("\n", (string) $cell))
                    ->map(fn (string $line) => $this->paragraph($line, $style))
                    ->implode('');
                $xmlCells[] = '<w:tc><w:tcPr><w:tcW w:w="'.$width.'" w:type="dxa"/><w:shd w:fill="'.$fill.'"/><w:tcMar><w:top w:w="100" w:type="dxa"/><w:left w:w="120" w:type="dxa"/><w:bottom w:w="100" w:type="dxa"/><w:right w:w="120" w:type="dxa"/></w:tcMar></w:tcPr>'.$paragraphs.'</w:tc>';
            }
            $xmlRows[] = '<w:tr>'.implode('', $xmlCells).'</w:tr>';
        }

        return '<w:tbl><w:tblPr><w:tblW w:w="9000" w:type="dxa"/><w:tblBorders><w:top w:val="single" w:sz="4" w:color="D1D5DB"/><w:left w:val="single" w:sz="4" w:color="D1D5DB"/><w:bottom w:val="single" w:sz="4" w:color="D1D5DB"/><w:right w:val="single" w:sz="4" w:color="D1D5DB"/><w:insideH w:val="single" w:sz="4" w:color="D1D5DB"/><w:insideV w:val="single" w:sz="4" w:color="D1D5DB"/></w:tblBorders></w:tblPr>'.implode('', $xmlRows).'</w:tbl>';
    }

    private function callout(string $title, string $body, string $color): string
    {
        return '<w:p><w:pPr><w:pStyle w:val="Callout"/><w:shd w:fill="'.$this->hex($color).'"/></w:pPr><w:r><w:rPr><w:b/><w:color w:val="FFFFFF"/></w:rPr><w:t>'.$this->e($title).'</w:t></w:r></w:p>'
            .'<w:p><w:pPr><w:pStyle w:val="Callout"/><w:shd w:fill="'.$this->hex($color).'"/></w:pPr><w:r><w:rPr><w:color w:val="FFFFFF"/></w:rPr><w:t>'.$this->e($body).'</w:t></w:r></w:p>';
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'fulfilled' => 'erfuellt',
            'optional' => 'optional vorbereitet',
            default => 'offen',
        };
    }

    private function paragraph(string $text, string $style): string
    {
        return '<w:p><w:pPr><w:pStyle w:val="'.$style.'"/></w:pPr><w:r><w:t xml:space="preserve">'.$this->e($text).'</w:t></w:r></w:p>';
    }

    private function pageBreak(): string
    {
        return '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
    }

    private function sectionProperties(): string
    {
        return '<w:sectPr><w:footerReference w:type="default" r:id="rIdFooter1"/><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" w:header="708" w:footer="708" w:gutter="0"/></w:sectPr>';
    }

    /**
     * @return array<string, mixed>
     */
    private function sectionContent(ReportDraft $draft, string $number): array
    {
        $section = collect($draft->sections)->firstWhere('number', $number);
        $content = Arr::get($section ?? [], 'content', []);

        return is_array($content) ? $content : ['text' => (string) $content];
    }

    private function footerXml(CaseFile $caseFile, array $brand): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:p><w:pPr><w:pStyle w:val="Footer"/></w:pPr><w:r><w:t>'.$this->e($this->template->footerLine($caseFile, $brand)).' | Seite </w:t></w:r><w:r><w:fldChar w:fldCharType="begin"/></w:r><w:r><w:instrText> PAGE </w:instrText></w:r><w:r><w:fldChar w:fldCharType="separate"/></w:r><w:r><w:t>1</w:t></w:r><w:r><w:fldChar w:fldCharType="end"/></w:r><w:r><w:t> / </w:t></w:r><w:r><w:fldChar w:fldCharType="begin"/></w:r><w:r><w:instrText> NUMPAGES </w:instrText></w:r><w:r><w:fldChar w:fldCharType="separate"/></w:r><w:r><w:t>1</w:t></w:r><w:r><w:fldChar w:fldCharType="end"/></w:r></w:p></w:ftr>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:style w:type="paragraph" w:styleId="Normal"><w:name w:val="Normal"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="22"/></w:rPr><w:pPr><w:spacing w:after="120"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="42"/></w:rPr><w:pPr><w:spacing w:before="240" w:after="360"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="Heading 1"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:color w:val="163B6D"/><w:sz w:val="30"/></w:rPr><w:pPr><w:outlineLvl w:val="0"/><w:spacing w:before="300" w:after="180"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Heading2"><w:name w:val="Heading 2"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="24"/></w:rPr><w:pPr><w:outlineLvl w:val="1"/><w:spacing w:before="220" w:after="120"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Eyebrow"><w:name w:val="Eyebrow"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:caps/><w:color w:val="176F62"/><w:sz w:val="20"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Meta"><w:name w:val="Meta"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:color w:val="4B5563"/><w:sz w:val="22"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Strong"><w:name w:val="Strong"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:sz w:val="22"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Metric"><w:name w:val="Metric"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:color w:val="163B6D"/><w:sz w:val="22"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="TableHeader"><w:name w:val="TableHeader"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="21"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Callout"><w:name w:val="Callout"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="24"/></w:rPr><w:pPr><w:spacing w:after="120"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Footer"><w:name w:val="Footer"/><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:color w:val="6B7280"/><w:sz w:val="18"/></w:rPr></w:style>'
            .'</w:styles>';
    }

    private function numberingXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:numbering xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:abstractNum w:abstractNumId="1"><w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="bullet"/><w:lvlText w:val="•"/><w:lvlJc w:val="left"/><w:pPr><w:ind w:left="720" w:hanging="360"/></w:pPr></w:lvl></w:abstractNum><w:num w:numId="1"><w:abstractNumId w:val="1"/></w:num></w:numbering>';
    }

    private function zipDocx(string $documentXml, string $footerXml, string $stylesXml, string $numberingXml): string
    {
        $path = tempnam(sys_get_temp_dir(), 'assessment-report-');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('word/document.xml', $documentXml);
        $zip->addFromString('word/styles.xml', $stylesXml);
        $zip->addFromString('word/numbering.xml', $numberingXml);
        $zip->addFromString('word/footer1.xml', $footerXml);
        $zip->addFromString('word/_rels/document.xml.rels', $this->documentRelsXml());
        $zip->close();

        $contents = file_get_contents($path);
        unlink($path);

        return $contents === false ? '' : $contents;
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/><Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/><Override PartName="/word/numbering.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.numbering+xml"/><Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/></Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>';
    }

    private function documentRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/><Relationship Id="rIdNumbering" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/numbering" Target="numbering.xml"/><Relationship Id="rIdFooter1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/></Relationships>';
    }

    private function e(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }

    private function hex(string $color): string
    {
        return ltrim($color, '#');
    }
}
