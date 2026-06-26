<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ResearchSubjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'case_file_id',
    'subject_key',
    'role',
    'organization',
    'research_objective',
    'jurisdiction',
    'metadata',
])]
class ResearchSubject extends Model
{
    /** @use HasFactory<ResearchSubjectFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }
}
