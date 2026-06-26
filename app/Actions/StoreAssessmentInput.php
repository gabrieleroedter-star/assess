<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\AssessmentInput;
use App\Models\CaseFile;
use App\Services\AssessmentInstrumentDetector;
use App\Services\AssessmentTextExtractor;

class StoreAssessmentInput
{
    public function __construct(
        private readonly AssessmentTextExtractor $textExtractor,
        private readonly AssessmentInstrumentDetector $instrumentDetector,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function __invoke(CaseFile $caseFile, array $data): AssessmentInput
    {
        $file = $data['file'] ?? null;

        if ($file) {
            $extracted = $this->textExtractor->extractFromUpload($file);
            $text = $extracted['text'];
            $storedPath = $extracted['stored_path'];
            $metadata = $extracted['metadata'];
        } else {
            $text = $this->textExtractor->extractFromText((string) $data['text']);
            $storedPath = null;
            $metadata = ['parser' => 'pasted_text'];
        }

        $detectedInstruments = $this->instrumentDetector->detect($text);

        return $caseFile->assessmentInputs()->create([
            'kind' => $data['kind'],
            'source_type' => $file ? 'upload' : 'pasted_text',
            'original_filename' => $file?->getClientOriginalName(),
            'stored_path' => $storedPath,
            'mime_type' => $file?->getMimeType(),
            'size_bytes' => $file?->getSize(),
            'text' => $text,
            'text_sha256' => hash('sha256', $text),
            'detected_instruments' => $detectedInstruments,
            'metadata' => $metadata,
        ]);
    }
}
