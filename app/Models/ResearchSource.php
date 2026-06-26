<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ResearchSourceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'case_file_id',
    'research_subject_id',
    'url',
    'title',
    'publisher',
    'published_at',
    'retrieved_at',
    'source_category',
    'credibility',
    'excerpt',
    'metadata',
])]
class ResearchSource extends Model
{
    /** @use HasFactory<ResearchSourceFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'retrieved_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    public function researchSubject(): BelongsTo
    {
        return $this->belongsTo(ResearchSubject::class);
    }

    public function findings(): HasMany
    {
        return $this->hasMany(ResearchFinding::class);
    }
}
