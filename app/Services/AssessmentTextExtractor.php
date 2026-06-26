<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class AssessmentTextExtractor
{
    /**
     * @return array{text: string, stored_path: string, metadata: array<string, mixed>}
     */
    public function extractFromUpload(UploadedFile $file): array
    {
        $path = $file->store('assessment-inputs', 'local');

        if (! is_string($path)) {
            throw new RuntimeException('Upload konnte nicht gespeichert werden.');
        }

        $absolutePath = Storage::disk('local')->path($path);
        $extension = Str::lower($file->getClientOriginalExtension());

        $text = match ($extension) {
            'txt', 'md', 'csv' => (string) file_get_contents($absolutePath),
            'docx' => $this->extractDocxText($absolutePath),
            'pdf' => $this->extractPdfText($absolutePath),
            default => '',
        };

        return [
            'text' => $this->normalizeWhitespace($text),
            'stored_path' => $path,
            'metadata' => [
                'parser' => $extension,
                'prototype_parser' => true,
            ],
        ];
    }

    public function extractFromText(string $text): string
    {
        return $this->normalizeWhitespace($text);
    }

    private function extractDocxText(string $absolutePath): string
    {
        $zip = new ZipArchive;

        if ($zip->open($absolutePath) !== true) {
            return '';
        }

        $xml = $zip->getFromName('word/document.xml') ?: '';
        $zip->close();

        $withoutTags = strip_tags(str_replace(['</w:p>', '</w:tr>'], "\n", $xml));

        return html_entity_decode($withoutTags, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function extractPdfText(string $absolutePath): string
    {
        $pythonText = $this->extractPdfTextWithPython($absolutePath);

        if ($pythonText !== '') {
            return $pythonText;
        }

        $bytes = (string) file_get_contents($absolutePath);

        preg_match_all('/\\(([^()]*)\\)/', $bytes, $matches);

        return implode(' ', $matches[1] ?? []);
    }

    private function extractPdfTextWithPython(string $absolutePath): string
    {
        $python = env('PDF_TEXT_PYTHON_BIN', '/Users/gabriele.roedter/.cache/codex-runtimes/codex-primary-runtime/dependencies/python/bin/python3');

        if (! is_string($python) || ! is_file($python)) {
            return '';
        }

        $script = <<<'PY'
import sys
try:
    import pdfplumber
except Exception:
    sys.exit(2)

path = sys.argv[1]
with pdfplumber.open(path) as pdf:
    print("\n".join((page.extract_text() or "") for page in pdf.pages))
PY;

        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open([$python, '-c', $script, $absolutePath], $descriptorSpec, $pipes);

        if (! is_resource($process)) {
            return '';
        }

        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]) ?: '';
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        return $exitCode === 0 ? $output : '';
    }

    private function normalizeWhitespace(string $text): string
    {
        $text = str_replace("\0", '', $text);
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/\R{3,}/', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
