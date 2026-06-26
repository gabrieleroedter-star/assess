<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CaseFile;
use App\Models\ReportDraft;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AssessmentReportHtmlRenderer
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

        return view('reports.assessment-html', [
            'brand' => $brand,
            'brandLogo' => $this->brandLogoDataUri($brand),
            'reportTitle' => $this->template->reportTitle($caseFile),
            'footerMeta' => $this->template->footerMeta($caseFile, $brand),
            'caseFile' => $caseFile,
            'draft' => $draft,
            'overview' => $overview,
            'dataBasis' => $dataBasis,
            'intelligence' => $intelligence,
            'toc' => $this->template->tableOfContents(),
            'instrumentStatus' => $this->template->instrumentStatus($dataBasis),
            'fileStamp' => now()->format('d.m.Y H:i'),
        ])->render();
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

    public function fileName(CaseFile $caseFile): string
    {
        $subject = Str::of($caseFile->subject_key)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '-')->trim('-')->lower();
        $role = Str::of($caseFile->role)->ascii()->replaceMatches('/[^A-Za-z0-9]+/', '-')->trim('-')->lower();

        return "assessment-report-{$subject}-{$role}.html";
    }
}
