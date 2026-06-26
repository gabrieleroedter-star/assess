<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ResearchFindingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'case_file_id',
    'research_source_id',
    'finding_type',
    'statement',
    'fact_or_opinion',
    'credibility',
    'confidence',
    'risk_level',
    'requires_clarification',
    'metadata',
])]
class ResearchFinding extends Model
{
    /** @use HasFactory<ResearchFindingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'requires_clarification' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    public function researchSource(): BelongsTo
    {
        return $this->belongsTo(ResearchSource::class);
    }
}
