<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CaseFile;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Str;

class BackgroundCheckPdfRenderer
{
    /**
     * @param  array<string, mixed>  $draft
     */
    public function render(CaseFile $caseFile, array $draft): string
    {
        $options = new Options;
        $options->set('defaultFont', 'Helvetica');
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);

        $html = view('reports.background-check-pdf', [
            'caseFile' => $caseFile,
            'draft' => $draft,
            'fileStamp' => now()->format('d.m.Y H:i'),
        ])->render();

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $this->addPageNumbers($dompdf, $caseFile);

        return $dompdf->output();
    }

    public function fileName(CaseFile $caseFile): string
    {
        $subject = Str::of($caseFile->subject_key)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '-')->trim('-')->lower();
        $role = Str::of($caseFile->role)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '-')->trim('-')->lower();

        return "background-check-report-{$subject}-{$role}.pdf";
    }

    private function addPageNumbers(Dompdf $dompdf, CaseFile $caseFile): void
    {
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('Helvetica');
        $canvas->page_text(
            42,
            812,
            'Vertraulich | Background-Check | Profil '.$caseFile->subject_key.' | '.$caseFile->organization.' | Seite {PAGE_NUM} / {PAGE_COUNT}',
            $font,
            7,
            [0.42, 0.45, 0.50],
        );
    }
}
