<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Arr;

class AssessmentReportPdfRenderer
{
    public function __construct(
        private readonly AssessmentReportTemplate $template,
    ) {}

    public function render(CaseFile $caseFile, ReportDraft $draft): string
    {
        $options = new Options;
        $options->set('defaultFont', 'Helvetica');
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $dataBasis = $this->sectionContent($draft, '02');

        $html = view('reports.assessment-pdf', [
            'caseFile' => $caseFile,
            'draft' => $draft,
            'overview' => $this->sectionContent($draft, '01'),
            'dataBasis' => $dataBasis,
            'intelligence' => $this->sectionContent($draft, '03'),
            'brand' => $brand = $this->template->branding((string) $caseFile->branding),
            'brandLogo' => $this->brandLogoDataUri($brand),
            'reportTitle' => $this->template->reportTitle($caseFile),
            'footerMeta' => $this->template->footerMeta($caseFile, $brand),
            'toc' => $this->template->tableOfContents(),
            'instrumentStatus' => $this->template->instrumentStatus($dataBasis),
            'fileStamp' => now()->format('d.m.Y H:i'),
        ])->render();

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $this->addPageNumbers($dompdf, $this->template->footerLine($caseFile, $brand));

        return $dompdf->output();
    }

    private function addPageNumbers(Dompdf $dompdf, string $footerLine): void
    {
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('Helvetica');
        $canvas->page_text(
            42,
            812,
            $footerLine.' | Seite {PAGE_NUM} / {PAGE_COUNT}',
            $font,
            7,
            [0.42, 0.45, 0.50],
        );
    }

    /**
     * @param  array<string, string|null>  $brand
     */
    private function brandLogoDataUri(array $brand): ?string
    {
        $path = $brand['logo_path'] ?? null;

        if (! is_string($path) || ! is_file($path)) {
            return null;
        }

        $contents = file_get_contents($path);

        return $contents === false ? null : 'data:image/png;base64,'.base64_encode($contents);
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
}
